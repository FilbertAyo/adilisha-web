<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecruitmentJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RecruitmentJobController extends Controller
{
    public function index(Request $request)
    {
        $query = RecruitmentJob::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('employment_type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('active')) {
            if ($request->active === '1') {
                $query->where('is_active', true);
            }
            if ($request->active === '0') {
                $query->where('is_active', false);
            }
        }

        $jobs = $query->withCount('applications')->orderByDesc('created_at')->paginate(15);

        return view('admin.recruitment.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.recruitment.jobs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:recruitment_jobs,slug'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        $job = RecruitmentJob::create($validated);

        return redirect()
            ->route('admin.recruitment.jobs.edit', $job)
            ->with('success', 'Recruitment job created successfully.');
    }

    public function show(RecruitmentJob $job)
    {
        $job->loadCount('applications');
        $applications = $job->applications()->orderByDesc('created_at')->limit(75)->get();
        $statusCounts = $job->applications()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('admin.recruitment.jobs.show', compact('job', 'applications', 'statusCounts'));
    }

    public function edit(RecruitmentJob $job)
    {
        return view('admin.recruitment.jobs.edit', compact('job'));
    }

    public function update(Request $request, RecruitmentJob $job)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:recruitment_jobs,slug,'.$job->id],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = $job->slug;
        }

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        if ($request->boolean('reopen_position')) {
            $validated['position_filled_at'] = null;
        } elseif ($request->boolean('mark_position_filled')) {
            $validated['position_filled_at'] = now();
        }

        $job->update($validated);

        return redirect()
            ->route('admin.recruitment.jobs.edit', $job)
            ->with('success', 'Recruitment job updated successfully.');
    }

    public function destroy(RecruitmentJob $job)
    {
        $job->delete();

        return redirect()
            ->route('admin.recruitment.jobs.index')
            ->with('success', 'Recruitment job deleted successfully.');
    }
}
