<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Interview Results</h5>
            <p class="text-muted mb-0">{{ $interview->title }}</p>
        </div>
        <a href="{{ route('admin.recruitment.interviews.edit', $interview) }}" class="text-secondary"> <i class="ti ti-arrow-left me-1"></i> Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Candidate</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Reason</th>
                        <th>Tab Switches</th>
                        <th>Score</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $session->invite?->candidate_name ?? '-' }}</td>
                            <td>{{ $session->invite?->candidate_email ?? '-' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($session->status)) }}</td>
                            <td>{{ $session->submitted_at?->format('M d, Y h:i A') ?? '-' }}</td>
                            <td>{{ $session->auto_submit_reason ?? '-' }}</td>
                            <td>{{ $session->tab_switch_count }}</td>
                            <td>{{ $session->score_total }}</td>
                            <td>
                                <a href="{{ route('admin.recruitment.interviews.results.show', [$interview, $session]) }}" class="btn btn-sm btn-outline-primary">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-muted text-center">No sessions yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{ $sessions->links() }}
        </div>
    </div>
</x-app-layout>

