<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Partnership Proposals</h5>
                    <p class="text-muted mb-0">Review incoming proposals and track collaboration progress.</p>
                </div>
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
                    <form method="GET" action="{{ route('admin.partnership-proposals.index') }}" class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small">Search</label>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Name, email, or organization..." value="{{ request('search') }}">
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
                                <a href="{{ route('admin.partnership-proposals.index') }}" class="btn btn-secondary">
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
                                    <th style="width: 16%;">Name</th>
                                    <th style="width: 16%;">Organization</th>
                                    <th style="width: 16%;">Contact</th>
                                    <th style="width: 12%;">Partnership Area</th>
                                    <th style="width: 9%;">Status</th>
                                    <th style="width: 12%;">Submitted</th>
                                    <th style="width: 13%;">Last Review</th>
                                    <th style="width: 8%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proposals as $proposal)
                                    @php
                                        $lastReview = $latestReviewByProposal[$proposal->id] ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ $proposal->id }}</td>
                                        <td>{{ $proposal->full_name }}</td>
                                        <td>{{ $proposal->organization_name }}</td>
                                        <td>
                                            <div>{{ $proposal->email }}</div>
                                            <div class="small text-muted">{{ $proposal->phone }}</div>
                                        </td>
                                        <td>{{ $proposal->partnership_area }}</td>
                                        <td>
                                            <span class="badge {{ \App\Models\PartnershipProposal::statusBadgeClass($proposal->status) }}">
                                                {{ $statusLabels[$proposal->status] ?? ucfirst($proposal->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $proposal->created_at?->format('M d, Y') }}</td>
                                        <td>
                                            @if($lastReview)
                                                <div class="small fw-semibold">{{ $lastReview->causer?->name ?? 'Unknown user' }}</div>
                                                <div class="small text-muted">{{ $lastReview->created_at?->diffForHumans() }}</div>
                                            @else
                                                <span class="text-muted small">Not reviewed yet</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.partnership-proposals.show', $proposal) }}" class="btn btn-sm btn-success" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No partnership proposals found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($proposals->hasPages())
                        <div class="mt-3">
                            {{ $proposals->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
