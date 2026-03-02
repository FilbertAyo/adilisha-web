<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecruitmentApplication;
use App\Models\RecruitmentJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecruitmentApplicationController extends Controller
{
    private const STATUSES = [
        'submitted',
        'reviewed',
        'shortlisted',
        'rejected',
        'hired',
    ];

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
        $statuses = self::STATUSES;

        return view('admin.recruitment.applications.index', compact('applications', 'jobs', 'statuses'));
    }

    public function show(RecruitmentApplication $application)
    {
        $application->load('job');
        $statuses = self::STATUSES;

        return view('admin.recruitment.applications.show', compact('application', 'statuses'));
    }

    public function downloadCv(RecruitmentApplication $application)
    {
        if (!$application->cv_path || !Storage::disk('public')->exists($application->cv_path)) {
            return redirect()
                ->back()
                ->with('error', 'CV file not found in storage.');
        }

        $path = storage_path('app/public/' . $application->cv_path);
        $fileName = 'CV_' . $application->name . '_' . ($application->job?->slug ?? 'job') . '.pdf';

        return response()->download($path, $fileName);
    }

    public function viewCv(RecruitmentApplication $application)
    {
        if (!$application->cv_path || !Storage::disk('public')->exists($application->cv_path)) {
            return redirect()
                ->back()
                ->with('error', 'CV file not found in storage.');
        }

        $path = Storage::disk('public')->path($application->cv_path);
        $fileName = 'CV_' . $application->name . '_' . ($application->job?->slug ?? 'job') . '.pdf';

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function updateStatus(Request $request, RecruitmentApplication $application)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', self::STATUSES)],
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.recruitment.applications.show', $application)
            ->with('success', 'Application status updated.');
    }

    public function destroy(RecruitmentApplication $application)
    {
        $application->delete();

        return redirect()
            ->route('admin.recruitment.applications.index')
            ->with('success', 'Application deleted successfully.');
    }
}

