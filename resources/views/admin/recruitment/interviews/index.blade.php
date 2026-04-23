<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Interviews</h5>
            <p class="text-muted mb-0">Manage online interview configurations.</p>
        </div>
        <a href="{{ route('admin.recruitment.interviews.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> New Interview
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="search" placeholder="Search interview title..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Search</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Job</th>
                        <th>Duration</th>
                        <th>Questions</th>
                        <th>Invites</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($interviews as $interview)
                        <tr>
                            <td>{{ $interview->id }}</td>
                            <td>{{ $interview->title }}</td>
                            <td>{{ $interview->job?->title ?? '-' }}</td>
                            <td>{{ $interview->duration_minutes }} min</td>
                            <td>{{ $interview->questions_count }}</td>
                            <td>{{ $interview->invites_count }}</td>
                            <td>
                                <span class="badge {{ $interview->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $interview->is_active ? 'Active' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.recruitment.interviews.edit', $interview) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="{{ route('admin.recruitment.interviews.results', $interview) }}" class="btn btn-sm btn-outline-info">Results</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-muted">No interviews found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $interviews->links() }}
        </div>
    </div>
</x-app-layout>

