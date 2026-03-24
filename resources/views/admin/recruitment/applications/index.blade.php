<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Recruitment Applications</h5>
                    <p class="text-muted mb-0">Pipeline: submitted → reviewed → shortlisted → interview → hired or rejected</p>
                </div>
                <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-secondary">
                    <i class="ti ti-briefcase me-1"></i> Jobs
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.recruitment.applications.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search name or email..."
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Job</label>
                            <select name="job_id" class="form-select">
                                <option value="">All Jobs</option>
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                        {{ $job->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-search"></i> Filter
                                </button>
                                <a href="{{ route('admin.recruitment.applications.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-refresh"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 6%;">ID</th>
                                    <th style="width: 20%;">Job</th>
                                    <th style="width: 16%;">Applicant</th>
                                    <th style="width: 16%;">Email</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 11%;">Submitted</th>
                                    <th style="width: 13%;">Last Review</th>
                                    <th style="width: 8%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($applications as $application)
                                    @php
                                        $lastReview = $latestReviewByApplication[$application->id] ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ $application->id }}</td>
                                        <td>
                                            <strong>{{ $application->job?->title ?? '—' }}</strong>
                                        </td>
                                        <td>{{ $application->name }}</td>
                                        <td>{{ $application->email }}</td>
                                        <td>
                                            <span class="badge {{ \App\Models\RecruitmentApplication::statusBadgeClass($application->status) }}">
                                                {{ $statusLabels[$application->status] ?? ucfirst($application->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $application->created_at?->format('M d, Y') }}</td>
                                        <td>
                                            @if($lastReview)
                                                <div class="small fw-semibold">
                                                    {{ $lastReview->causer?->name ?? 'Unknown user' }}
                                                </div>
                                                <div class="small text-muted">
                                                    {{ $lastReview->created_at?->diffForHumans() }}
                                                </div>
                                            @else
                                                <span class="text-muted small">Not reviewed yet</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.recruitment.applications.show', $application) }}" class="btn btn-sm btn-success" title="View">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.recruitment.applications.download-cv', $application) }}" class="btn btn-sm btn-primary" title="Download CV">
                                                    <i class="ti ti-download"></i>
                                                </a>
                                                <form action="{{ route('admin.recruitment.applications.destroy', $application) }}" method="POST"
                                                      onsubmit="return confirm('Delete this application? This will delete the stored CV file.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No applications found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($applications->hasPages())
                        <div class="mt-3">
                            {{ $applications->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
