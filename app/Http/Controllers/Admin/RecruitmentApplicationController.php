<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecruitmentApplication;
use App\Models\RecruitmentJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Activitylog\Models\Activity;

class RecruitmentApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = RecruitmentApplication::with('job')->orderByDesc('created_at');

        if ($request->filled('job_id')) {
            $query->where('recruitment_job_id', $request->job_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate(20)->withQueryString();
        $jobs = RecruitmentJob::orderByDesc('created_at')->get(['id', 'title']);
        $statuses = RecruitmentApplication::pipelineStatuses();
        $statusLabels = RecruitmentApplication::statusLabels();
        $latestReviewByApplication = [];

        $applicationIds = $applications->getCollection()->pluck('id')->all();

        if (! empty($applicationIds)) {
            $latestActivities = Activity::query()
                ->with('causer')
                ->where('subject_type', RecruitmentApplication::class)
                ->whereIn('subject_id', $applicationIds)
                ->where('description', 'updated')
                ->latest()
                ->get()
                ->unique('subject_id');

            $latestReviewByApplication = $latestActivities->keyBy('subject_id');
        }

        return view('admin.recruitment.applications.index', compact(
            'applications',
            'jobs',
            'statuses',
            'statusLabels',
            'latestReviewByApplication'
        ));
    }

    public function show(RecruitmentApplication $application)
    {
        $application->load('job');
        $statuses = RecruitmentApplication::pipelineStatuses();
        $statusLabels = RecruitmentApplication::statusLabels();
        $reviewActivities = Activity::query()
            ->with('causer')
            ->where('subject_type', RecruitmentApplication::class)
            ->where('subject_id', $application->id)
            ->where('description', 'updated')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.recruitment.applications.show', compact(
            'application',
            'statuses',
            'statusLabels',
            'reviewActivities'
        ));
    }

    public function downloadCv(RecruitmentApplication $application)
    {
        if (! $application->cv_path || ! Storage::disk('public')->exists($application->cv_path)) {
            return redirect()
                ->back()
                ->with('error', 'CV file not found in storage.');
        }

        $path = Storage::disk('public')->path($application->cv_path);
        $fileName = 'CV_'.$application->name.'_'.($application->job?->slug ?? 'job').'.pdf';

        return response()->download($path, $fileName);
    }

    public function viewCv(RecruitmentApplication $application)
    {
        if (! $application->cv_path || ! Storage::disk('public')->exists($application->cv_path)) {
            return redirect()
                ->back()
                ->with('error', 'CV file not found in storage.');
        }

        $path = Storage::disk('public')->path($application->cv_path);
        $fileName = 'CV_'.$application->name.'_'.($application->job?->slug ?? 'job').'.pdf';

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$fileName.'"',
        ]);
    }

    public function updateStatus(Request $request, RecruitmentApplication $application)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(RecruitmentApplication::pipelineStatuses())],
        ]);

        $closeJobListing = $request->boolean('close_job_listing');

        $previousStatus = $application->status;
        $newStatus = $validated['status'];

        $application->status = $newStatus;

        if ($newStatus === 'hired') {
            $application->hired_at = now();
            if ($closeJobListing) {
                $application->job?->update([
                    'position_filled_at' => now(),
                    'is_active' => false,
                ]);
            }
        } else {
            $application->hired_at = null;
        }

        $application->save();

        $message = 'Application status updated.';
        if ($newStatus === 'hired' && $previousStatus !== 'hired') {
            $message = 'Candidate marked as hired.';
            if ($closeJobListing) {
                $message .= ' Job listing closed and marked inactive.';
            }
        }

        return redirect()
            ->route('admin.recruitment.applications.show', $application)
            ->with('success', $message);
    }

    public function updateNotes(Request $request, RecruitmentApplication $application)
    {
        $validated = $request->validate([
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $application->update([
            'internal_notes' => $validated['internal_notes'],
        ]);

        return redirect()
            ->route('admin.recruitment.applications.show', $application)
            ->with('success', 'Internal notes saved.');
    }

    public function destroy(RecruitmentApplication $application)
    {
        $application->delete();

        return redirect()
            ->route('admin.recruitment.applications.index')
            ->with('success', 'Application deleted successfully.');
    }
}
