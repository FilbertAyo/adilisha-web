<?php

namespace App\Http\Controllers\Interview;

use App\Http\Controllers\Controller;
use App\Models\InterviewInvite;
use App\Models\InterviewQuestion;
use App\Models\InterviewSession;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TakeInterviewController extends Controller
{
    public function magic(string $token)
    {
        $invite = InterviewInvite::query()
            ->with('interview.questions')
            ->where('token_hash', hash('sha256', $token))
            ->firstOrFail();

        if ($invite->status === InterviewInvite::STATUS_REVOKED) {
            abort(403, 'This invite has been revoked.');
        }

        if ($invite->expires_at->isPast()) {
            $invite->update(['status' => InterviewInvite::STATUS_EXPIRED]);
            abort(403, 'This invite has expired.');
        }

        $attemptsUsed = $invite->sessions()->count();
        if ($attemptsUsed >= $invite->interview->max_attempts) {
            abort(403, 'Maximum interview attempts reached.');
        }

        $session = $invite->sessions()->latest()->first();
        if (! $session || in_array($session->status, [InterviewSession::STATUS_SUBMITTED, InterviewSession::STATUS_AUTO_SUBMITTED, InterviewSession::STATUS_EXPIRED], true)) {
            $session = $invite->sessions()->create([
                'status' => InterviewSession::STATUS_NOT_STARTED,
            ]);
        }

        $invite->update([
            'status' => InterviewInvite::STATUS_ACCESSED,
            'consumed_at' => now(),
        ]);

        session([
            'interview_invite_id' => $invite->id,
            'interview_session_id' => $session->id,
        ]);

        return redirect()->route('interviews.take', $session);
    }

    public function take(InterviewSession $session)
    {
        $session->load([
            'invite.interview.questions',
            'answers',
        ]);

        $interview = $session->invite->interview;
        $questions = $interview->questions;
        $answers = $session->answers->keyBy('interview_question_id');

        $secondsLeft = 0;
        if ($session->status === InterviewSession::STATUS_NOT_STARTED) {
            $secondsLeft = $interview->duration_minutes * 60;
        } elseif ($session->expires_at) {
            $secondsLeft = max(0, now()->diffInSeconds($session->expires_at, false));
        }

        return view('interviews.take', compact('session', 'interview', 'questions', 'answers', 'secondsLeft'));
    }

    public function start(Request $request, InterviewSession $session)
    {
        $session->load('invite.interview');

        if ($session->status !== InterviewSession::STATUS_NOT_STARTED) {
            return response()->json(['ok' => true]);
        }

        if ($session->invite->interview->camera_required && ! $session->camera_verified) {
            return response()->json([
                'ok' => false,
                'message' => 'Camera verification is required before starting this interview.',
            ], 422);
        }

        $session->update([
            'status' => InterviewSession::STATUS_IN_PROGRESS,
            'started_at' => now(),
            'expires_at' => now()->addMinutes($session->invite->interview->duration_minutes),
        ]);

        $session->invite->update(['status' => InterviewInvite::STATUS_STARTED]);

        return response()->json(['ok' => true]);
    }

    public function verifyCamera(InterviewSession $session)
    {
        $session->update([
            'camera_verified' => true,
            'camera_verified_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function saveAnswer(Request $request, InterviewSession $session, InterviewQuestion $question)
    {
        if ($question->interview_id !== $session->invite->interview_id) {
            abort(404);
        }

        if ($this->isFinalized($session)) {
            return response()->json(['ok' => false, 'message' => 'Interview already finalized.'], 422);
        }

        $maxText = $question->type === InterviewQuestion::TYPE_LONG ? 50000 : 10000;

        $request->validate([
            'selected_option' => ['nullable', 'string', 'max:2000'],
            'answer_text' => ['nullable', 'string', 'max:'.$maxText],
        ]);

        $session->answers()->updateOrCreate(
            ['interview_question_id' => $question->id],
            [
                'selected_option' => $request->input('selected_option'),
                'answer_text' => $request->input('answer_text'),
                'answered_at' => now(),
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function heartbeat(InterviewSession $session)
    {
        if ($this->isFinalized($session)) {
            return response()->json(['ok' => true, 'finalized' => true]);
        }

        if ($session->expires_at && now()->greaterThanOrEqualTo($session->expires_at)) {
            $this->finalize($session, InterviewSession::STATUS_AUTO_SUBMITTED, InterviewSession::REASON_TIMER_END);
            return response()->json(['ok' => true, 'finalized' => true]);
        }

        return response()->json(['ok' => true, 'finalized' => false]);
    }

    public function submit(Request $request, InterviewSession $session)
    {
        if ($this->isFinalized($session)) {
            return response()->json(['ok' => true, 'already_finalized' => true]);
        }

        $validated = $request->validate([
            'mode' => ['nullable', Rule::in(['manual', 'tab_switch', 'timer_end'])],
        ]);

        $mode = $validated['mode'] ?? 'manual';
        $status = $mode === 'manual' ? InterviewSession::STATUS_SUBMITTED : InterviewSession::STATUS_AUTO_SUBMITTED;
        $reason = match ($mode) {
            'tab_switch' => InterviewSession::REASON_TAB_SWITCH,
            'timer_end' => InterviewSession::REASON_TIMER_END,
            default => InterviewSession::REASON_MANUAL,
        };

        if ($mode === 'tab_switch') {
            $session->increment('tab_switch_count');
        }

        $this->finalize($session, $status, $reason);

        return response()->json(['ok' => true]);
    }

    protected function isFinalized(InterviewSession $session): bool
    {
        return in_array($session->status, [
            InterviewSession::STATUS_SUBMITTED,
            InterviewSession::STATUS_AUTO_SUBMITTED,
            InterviewSession::STATUS_EXPIRED,
        ], true);
    }

    protected function finalize(InterviewSession $session, string $status, string $reason): void
    {
        $session->refresh()->load(['invite.interview.questions', 'answers']);

        if ($this->isFinalized($session)) {
            return;
        }

        $scoreMcq = 0;
        foreach ($session->invite->interview->questions as $question) {
            if ($question->type !== InterviewQuestion::TYPE_MCQ) {
                continue;
            }

            $answer = $session->answers->firstWhere('interview_question_id', $question->id);
            $selected = trim((string) ($answer?->selected_option ?? ''));
            $correct = trim((string) ($question->correct_option ?? ''));
            if ($selected !== '' && $correct !== '' && mb_strtolower($selected) === mb_strtolower($correct)) {
                $scoreMcq += $question->marks;
            }
        }

        $session->update([
            'status' => $status,
            'auto_submit_reason' => $reason,
            'submitted_at' => now(),
            'score_mcq' => $scoreMcq,
            'score_total' => $scoreMcq,
        ]);

        $session->invite->update([
            'status' => InterviewInvite::STATUS_SUBMITTED,
        ]);
    }
}

