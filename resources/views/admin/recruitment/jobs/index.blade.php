<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Recruitment Jobs</h5>
                    <p class="text-muted mb-0">Create and manage job postings shown on the recruitment portal</p>
                </div>
                <a href="{{ route('admin.recruitment.jobs.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> New Job
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.recruitment.jobs.index') }}" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Search by title, location, type..."
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Active</label>
                            <select name="active" class="form-select">
                                <option value="">All</option>
                                <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-search"></i> Filter
                                </button>
                                <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-secondary">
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
                                    <th>Title</th>
                                    <th style="width: 18%;">Location</th>
                                    <th style="width: 16%;">Type</th>
                                    <th style="width: 12%;">Deadline</th>
                                    <th style="width: 8%;">Active</th>
                                    <th style="width: 10%;">Filled</th>
                                    <th style="width: 14%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jobs as $job)
                                    <tr>
                                        <td>{{ $job->id }}</td>
                                        <td>
                                            <strong>{{ $job->title }}</strong>
                                            <br>
                                            <small class="text-muted">Slug: {{ $job->slug }}</small>
                                        </td>
                                        <td>{{ $job->location ?? '—' }}</td>
                                        <td>{{ $job->employment_type ?? '—' }}</td>
                                        <td>{{ $job->deadline ? $job->deadline->format('M d, Y') : '—' }}</td>
                                        <td>
                                            @if($job->is_active)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($job->position_filled_at)
                                                <span class="badge bg-warning text-dark" title="{{ $job->position_filled_at->format('M d, Y') }}">Yes</span>
                                            @else
                                                <span class="badge bg-light text-dark border">Open</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.recruitment.jobs.show', $job) }}" class="btn btn-sm btn-success" title="View">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.recruitment.jobs.edit', $job) }}" class="btn btn-sm btn-info" title="Edit">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.recruitment.jobs.destroy', $job) }}" method="POST"
                                                      onsubmit="return confirm('Delete this job? This will also delete associated applications.');">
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
                                        <td colspan="8" class="text-center">No jobs found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($jobs->hasPages())
                        <div class="mt-3">
                            {{ $jobs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

