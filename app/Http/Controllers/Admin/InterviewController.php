<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InterviewMagicLinkMail;
use App\Models\Interview;
use App\Models\InterviewInvite;
use App\Models\InterviewQuestion;
use App\Models\InterviewSession;
use App\Models\RecruitmentApplication;
use App\Models\RecruitmentJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class InterviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Interview::query()->with('job')->withCount(['questions', 'invites']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('title', 'like', "%{$search}%");
        }

        $interviews = $query->latest()->paginate(20)->withQueryString();

        return view('admin.recruitment.interviews.index', compact('interviews'));
    }

    public function create()
    {
        $jobs = RecruitmentJob::query()->latest()->get(['id', 'title']);

        return view('admin.recruitment.interviews.create', compact('jobs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recruitment_job_id' => ['nullable', 'exists:recruitment_jobs,id'],
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'camera_required' => ['nullable', 'boolean'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['camera_required'] = $request->boolean('camera_required');

        $interview = Interview::create($validated);

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Interview created successfully.');
    }

    public function edit(Interview $interview)
    {
        $interview->load(['questions', 'invites.sessions', 'job']);
        $jobs = RecruitmentJob::query()->latest()->get(['id', 'title']);
        $applications = RecruitmentApplication::query()
            ->where('status', 'shortlisted')
            ->latest()
            ->limit(100)
            ->get(['id', 'name', 'email']);

        return view('admin.recruitment.interviews.edit', compact('interview', 'jobs', 'applications'));
    }

    public function update(Request $request, Interview $interview)
    {
        $validated = $request->validate([
            'recruitment_job_id' => ['nullable', 'exists:recruitment_jobs,id'],
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'camera_required' => ['nullable', 'boolean'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['camera_required'] = $request->boolean('camera_required');

        $interview->update($validated);

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Interview updated successfully.');
    }

    public function destroy(Interview $interview)
    {
        $interview->delete();

        return redirect()
            ->route('admin.recruitment.interviews.index')
            ->with('success', 'Interview deleted successfully.');
    }

    public function storeQuestion(Request $request, Interview $interview)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in([InterviewQuestion::TYPE_MCQ, InterviewQuestion::TYPE_SHORT])],
            'prompt' => ['required', 'string'],
            'marks' => ['required', 'integer', 'min:1', 'max:100'],
            'options' => ['nullable', 'string'],
            'correct_option' => ['nullable', 'string', 'max:2000'],
            'expected_answer' => ['nullable', 'string'],
        ]);

        $nextOrder = (int) $interview->questions()->max('display_order') + 1;

        $options = null;
        if ($validated['type'] === InterviewQuestion::TYPE_MCQ) {
            $parsed = collect(preg_split('/\r\n|\r|\n/', $validated['options'] ?? ''))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all();
            $options = $parsed;
        }

        $interview->questions()->create([
            'display_order' => $nextOrder,
            'type' => $validated['type'],
            'prompt' => $validated['prompt'],
            'options' => $options,
            'correct_option' => $validated['correct_option'] ?: null,
            'expected_answer' => $validated['expected_answer'] ?: null,
            'marks' => $validated['marks'],
        ]);

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Question added.');
    }

    public function updateQuestion(Request $request, Interview $interview, InterviewQuestion $question)
    {
        abort_unless($question->interview_id === $interview->id, 404);

        $validated = $request->validate([
            'type' => ['required', Rule::in([InterviewQuestion::TYPE_MCQ, InterviewQuestion::TYPE_SHORT])],
            'prompt' => ['required', 'string'],
            'marks' => ['required', 'integer', 'min:1', 'max:100'],
            'display_order' => ['required', 'integer', 'min:1'],
            'options' => ['nullable', 'string'],
            'correct_option' => ['nullable', 'string', 'max:2000'],
            'expected_answer' => ['nullable', 'string'],
        ]);

        $options = null;
        if ($validated['type'] === InterviewQuestion::TYPE_MCQ) {
            $options = collect(preg_split('/\r\n|\r|\n/', $validated['options'] ?? ''))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all();
        }

        $question->update([
            'display_order' => $validated['display_order'],
            'type' => $validated['type'],
            'prompt' => $validated['prompt'],
            'options' => $options,
            'correct_option' => $validated['correct_option'] ?: null,
            'expected_answer' => $validated['expected_answer'] ?: null,
            'marks' => $validated['marks'],
        ]);

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Question updated.');
    }

    public function destroyQuestion(Interview $interview, InterviewQuestion $question)
    {
        abort_unless($question->interview_id === $interview->id, 404);
        $question->delete();

        $interview->questions()->orderBy('display_order')->get()->values()->each(function ($item, $index) {
            $item->update(['display_order' => $index + 1]);
        });

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Question deleted.');
    }

    public function sendInvite(Request $request, Interview $interview)
    {
        $validated = $request->validate([
            'candidate_name' => ['required', 'string', 'max:255'],
            'candidate_email' => ['required', 'email', 'max:255'],
            'recruitment_application_id' => ['nullable', 'exists:recruitment_applications,id'],
            'expires_in_hours' => ['required', 'integer', 'min:1', 'max:168'],
        ]);

        $plainToken = InterviewInvite::generatePlainToken();

        $invite = $interview->invites()->create([
            'recruitment_application_id' => $validated['recruitment_application_id'] ?: null,
            'candidate_name' => $validated['candidate_name'],
            'candidate_email' => $validated['candidate_email'],
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addHours((int) $validated['expires_in_hours']),
            'status' => InterviewInvite::STATUS_PENDING,
        ]);

        $magicLink = URL::route('interviews.magic', ['token' => $plainToken]);
        Mail::to($invite->candidate_email)->send(new InterviewMagicLinkMail($invite, $magicLink));

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Interview invite sent successfully.');
    }

    public function revokeInvite(Interview $interview, InterviewInvite $invite)
    {
        abort_unless($invite->interview_id === $interview->id, 404);
        $invite->update([
            'status' => InterviewInvite::STATUS_REVOKED,
            'consumed_at' => now(),
        ]);

        return redirect()
            ->route('admin.recruitment.interviews.edit', $interview)
            ->with('success', 'Invite revoked.');
    }

    public function results(Interview $interview)
    {
        $sessions = InterviewSession::query()
            ->whereHas('invite', fn ($q) => $q->where('interview_id', $interview->id))
            ->with('invite')
            ->latest()
            ->paginate(20);

        return view('admin.recruitment.interviews.results', compact('interview', 'sessions'));
    }

    public function showResult(Interview $interview, InterviewSession $session)
    {
        abort_unless($session->invite?->interview_id === $interview->id, 404);

        $session->load([
            'invite',
            'answers.question',
        ]);

        return view('admin.recruitment.interviews.result-show', compact('interview', 'session'));
    }

    public function scoreShortAnswers(Request $request, Interview $interview, InterviewSession $session)
    {
        abort_unless($session->invite?->interview_id === $interview->id, 404);

        $session->load(['answers.question']);

        $validated = $request->validate([
            'scores' => ['nullable', 'array'],
            'scores.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $scores = $validated['scores'] ?? [];
        foreach ($session->answers as $answer) {
            if ($answer->question?->type !== InterviewQuestion::TYPE_SHORT) {
                continue;
            }

            $raw = $scores[$answer->id] ?? null;
            $newScore = $raw === null || $raw === '' ? null : (int) $raw;
            $maxMarks = (int) ($answer->question?->marks ?? 0);
            if ($newScore !== null) {
                $newScore = max(0, min($newScore, $maxMarks));
            }

            $answer->update([
                'awarded_marks' => $newScore,
            ]);
        }

        $this->recalculateSessionScores($session);

        return redirect()
            ->route('admin.recruitment.interviews.results.show', [$interview, $session])
            ->with('success', 'Short-answer scoring updated.');
    }

    protected function recalculateSessionScores(InterviewSession $session): void
    {
        $session->refresh()->load(['answers.question']);

        $scoreMcq = 0;
        $scoreShort = 0;
        foreach ($session->answers as $answer) {
            $question = $answer->question;
            if (! $question) {
                continue;
            }

            if ($question->type === InterviewQuestion::TYPE_MCQ) {
                $selected = trim((string) ($answer->selected_option ?? ''));
                $correct = trim((string) ($question->correct_option ?? ''));
                if ($selected !== '' && $correct !== '' && mb_strtolower($selected) === mb_strtolower($correct)) {
                    $scoreMcq += (int) $question->marks;
                }
                continue;
            }

            if ($question->type === InterviewQuestion::TYPE_SHORT && $answer->awarded_marks !== null) {
                $scoreShort += (int) $answer->awarded_marks;
            }
        }

        $session->update([
            'score_mcq' => $scoreMcq,
            'score_total' => $scoreMcq + $scoreShort,
        ]);
    }
}

