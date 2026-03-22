<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\RecruitmentApplication;
use App\Models\RecruitmentJob;
use Illuminate\Http\Request;

class RecruitmentController extends Controller
{
    public function index()
    {
        $jobs = RecruitmentJob::active()
            ->acceptingApplications()
            ->orderByDesc('created_at')
            ->get();

        return view('landing.resources.recruit', compact('jobs'));
    }

    public function show(RecruitmentJob $job)
    {
        abort_unless($job->is_active, 404);

        return view('landing.resources.recruit-show', compact('job'));
    }

    public function apply(Request $request, RecruitmentJob $job)
    {
        abort_unless($job->isAcceptingApplications(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'cover_letter' => ['required', 'string', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:10240'], // 10MB
        ]);

        $cv = $request->file('cv');
        $cvName = time().'_'.$cv->getClientOriginalName();
        $cvPath = $cv->storeAs('recruitment/cv', $cvName, 'public');

        RecruitmentApplication::create([
            'recruitment_job_id' => $job->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cover_letter' => $validated['cover_letter'],
            'cv_path' => $cvPath,
            'status' => 'submitted',
        ]);

        return redirect()
            ->route('resources.recruit.show', $job)
            ->with('success', 'Your application has been submitted successfully.');
    }
}
