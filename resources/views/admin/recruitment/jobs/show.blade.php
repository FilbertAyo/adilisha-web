<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Recruitment Job</h5>
                    <p class="text-muted mb-0">{{ $job->title }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('resources.recruit.show', $job->slug) }}" target="_blank" class="btn btn-success">
                        <i class="ti ti-external-link me-1"></i> View on Site
                    </a>
                    <a href="{{ route('admin.recruitment.jobs.edit', $job) }}" class="btn btn-info">
                        <i class="ti ti-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <small class="text-muted d-block">Slug</small>
                            <strong>{{ $job->slug }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Location</small>
                            <strong>{{ $job->location ?? '—' }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Type</small>
                            <strong>{{ $job->employment_type ?? '—' }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Deadline</small>
                            <strong>{{ $job->deadline ? $job->deadline->format('M d, Y') : '—' }}</strong>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-3">
                            <small class="text-muted d-block">Active</small>
                            @if($job->is_active)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Applications</small>
                            <strong>{{ $job->applications_count ?? 0 }}</strong>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Created</small>
                            <strong>{{ $job->created_at?->format('M d, Y h:i A') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Description</h6>
                    @if($job->description)
                        <div style="white-space: pre-wrap;">{{ $job->description }}</div>
                    @else
                        <div class="text-muted">No description provided.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

