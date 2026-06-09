<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Publication Access Requests</h5>
                    <p class="text-muted mb-0">Review and manage publication access requests from website visitors.</p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.publication-access-requests.index') }}" class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small">Search</label>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Reference, name, email, or country..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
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
                        <div class="col-md-4">
                            <label class="form-label small">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="ti ti-search"></i> Filter
                                </button>
                                <a href="{{ route('admin.publication-access-requests.index') }}" class="btn btn-secondary">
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
                                    <th>Reference</th>
                                    <th>Applicant</th>
                                    <th>Publication</th>
                                    <th>Country</th>
                                    <th>Status</th>
                                    <th>Requested</th>
                                    <th>Last Review</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $accessRequest)
                                    @php
                                        $lastReview = $latestReviewByRequest[$accessRequest->id] ?? null;
                                    @endphp
                                    <tr>
                                        <td><code>{{ $accessRequest->request_number }}</code></td>
                                        <td>
                                            <div>{{ $accessRequest->full_name }}</div>
                                            <div class="small text-muted">{{ $accessRequest->email }}</div>
                                        </td>
                                        <td>{{ $accessRequest->report?->title ?? 'N/A' }}</td>
                                        <td>{{ $accessRequest->country }}</td>
                                        <td>
                                            <span class="badge {{ \App\Models\PublicationAccessRequest::statusBadgeClass($accessRequest->status) }}">
                                                {{ $statusLabels[$accessRequest->status] ?? ucfirst($accessRequest->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $accessRequest->created_at?->format('M d, Y') }}</td>
                                        <td>
                                            @if($lastReview)
                                                <div class="small fw-semibold">{{ $lastReview->causer?->name ?? 'Unknown user' }}</div>
                                                <div class="small text-muted">{{ $lastReview->created_at?->diffForHumans() }}</div>
                                            @else
                                                <span class="text-muted small">Not reviewed yet</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.publication-access-requests.show', $accessRequest) }}" class="btn btn-sm btn-success" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No access requests found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($requests->hasPages())
                        <div class="mt-3">
                            {{ $requests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
