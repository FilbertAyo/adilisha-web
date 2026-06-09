<x-app-layout>
    @if(($shortlistedApplications ?? collect())->isNotEmpty())
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;">
            @foreach($shortlistedApplications as $shortlistedApp)
                <div class="toast hide shortlisted-toast mb-2" role="alert" aria-live="assertive" aria-atomic="true"
                    data-bs-autohide="false">
                    <div class="toast-header">
                        <img src="{{ asset('front-end/images/logo/logo-dark.png') }}" class="img-fluid me-2"
                            alt="Adilisha" style="width: 17px;">
                        <strong class="me-auto">Application Shortlisted</strong>
                        <small>{{ $shortlistedApp->updated_at?->diffForHumans() }}</small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        <div class="fw-semibold">{{ $shortlistedApp->name }}</div>
                        <div class="small text-muted mb-2">{{ $shortlistedApp->job?->title ?? 'Job' }}</div>
                        <a href="{{ route('admin.recruitment.applications.show', $shortlistedApp) }}"
                            class="btn btn-sm btn-light-primary">Open application</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Dashboard Overview</h5>
                    <p class="text-muted mb-0">Welcome back! Here's what's happening with your content.</p>
                </div>
                <div>
                    <small class="text-muted">Last updated: {{ now()->format('M d, Y h:i A') }}</small>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <!-- Blog Posts Statistics -->
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Blog Posts</p>
                                    <h4 class="mb-0">{{ $stats['blogs_total'] }}</h4>
                                    <small class="text-info">
                                        <i class="ti ti-eye"></i> {{ $stats['blogs_published'] }} Published
                                    </small>
                                </div>
                                <div class="avatar-lg bg-light-info rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-article text-info" style="font-size: 28px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gallery Statistics -->
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Gallery Items</p>
                                    <h4 class="mb-0">{{ $stats['gallery_total'] }}</h4>
                                    <small class="text-success">
                                        <i class="ti ti-check"></i> {{ $stats['gallery_active'] }} Active
                                    </small>
                                </div>
                                <div class="avatar-lg bg-light-success rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-photo text-success" style="font-size: 28px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Members Statistics -->
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Team Members</p>
                                    <h4 class="mb-0">{{ $stats['team_total'] }}</h4>
                                    <small class="text-success">
                                        <i class="ti ti-users"></i> {{ $stats['team_active'] }} Active
                                    </small>
                                </div>
                                <div class="avatar-lg bg-light-warning rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-users-group text-warning" style="font-size: 28px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
          
                <div class="col-md-4 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Users</p>
                                    <h4 class="mb-0">{{ $stats['users_total'] }}</h4>
                                </div>
                                <div class="avatar-lg bg-light-secondary rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-user text-secondary" style="font-size: 24px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Publications</p>
                                    <h4 class="mb-0">{{ $stats['publications_total'] ?? $stats['reports_total'] }}</h4>
                                    <small class="text-success">
                                        <i class="ti ti-eye"></i> {{ $stats['publications_published'] ?? 0 }} Published
                                    </small>
                                </div>
                                <div class="avatar-lg bg-light-primary rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-file-text text-primary" style="font-size: 24px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    <div class="col-md-4 col-xl-2">
                        <div class="card border shadow-none mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="text-muted mb-1 small">Total Views</p>
                                        <h4 class="mb-0">{{ $stats['total_views'] }}</h4>
                                    </div>
                                </div>
                             
                            </div>
                        </div>
                    </div>
                </div>

            @if(($stats['recruitment_pending'] ?? 0) > 0)
                <div class="mb-3">
                    <div class="alert alert-primary alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="ti ti-bell fs-4 me-3 flex-shrink-0"></i>
                        <div class="flex-grow-1">
                            <strong>Recruitment</strong> — {{ $stats['recruitment_pending'] }} new
                            {{ Str::plural('application', $stats['recruitment_pending']) }} awaiting review.
                            <a href="{{ route('admin.recruitment.applications.index', ['status' => 'submitted']) }}"
                                class="alert-link fw-semibold">Review queue</a>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            <!-- Recruitment overview (template: dashboard list + bc_alert) -->
            <div class="row mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Open jobs</p>
                                    <h4 class="mb-0">{{ $stats['recruitment_open_jobs'] ?? 0 }}</h4>
                                    <small class="text-primary">
                                        <i class="ti ti-briefcase"></i> Accepting applications
                                    </small>
                                </div>
                                <div
                                    class="avatar-lg bg-light-primary rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-briefcase text-primary" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Applications</p>
                                    <h4 class="mb-0">{{ $stats['recruitment_applications_total'] ?? 0 }}</h4>
                                    <small class="text-muted">All time</small>
                                </div>
                                <div
                                    class="avatar-lg bg-light-info rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-file-text text-info" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Pending review</p>
                                    <h4 class="mb-0">{{ $stats['recruitment_pending'] ?? 0 }}</h4>
                                    <small class="text-warning">
                                        <i class="ti ti-clock"></i> Submitted
                                    </small>
                                </div>
                                <div
                                    class="avatar-lg bg-light-warning rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-hourglass-high text-warning" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Hired</p>
                                    <h4 class="mb-0">{{ $stats['recruitment_hired'] ?? 0 }}</h4>
                                    <small class="text-success">
                                        <i class="ti ti-circle-check"></i> Total
                                    </small>
                                </div>
                                <div
                                    class="avatar-lg bg-light-success rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-user-check text-success" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(($stats['partnership_proposals_pending'] ?? 0) > 0)
                <div class="mb-3">
                    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="ti ti-bell fs-4 me-3 flex-shrink-0"></i>
                        <div class="flex-grow-1">
                            <strong>Partnerships</strong> —
                            {{ $stats['partnership_proposals_pending'] }} new
                            {{ Str::plural('proposal', $stats['partnership_proposals_pending']) }} waiting for review.
                            <a href="{{ route('admin.partnership-proposals.index', ['status' => 'submitted']) }}"
                               class="alert-link fw-semibold">Open queue</a>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if(($stats['publication_requests_pending'] ?? 0) > 0)
                <div class="mb-3">
                    <div class="alert alert-info alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="ti ti-lock-access fs-4 me-3 flex-shrink-0"></i>
                        <div class="flex-grow-1">
                            <strong>Publication access</strong> —
                            {{ $stats['publication_requests_pending'] }} pending
                            {{ Str::plural('request', $stats['publication_requests_pending']) }} waiting for review.
                            <a href="{{ route('admin.publication-access-requests.index', ['status' => 'pending']) }}"
                               class="alert-link fw-semibold">Open queue</a>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            <div class="row mb-4">
                <div class="col-md-6 col-xl-4">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Partnership proposals</p>
                                    <h4 class="mb-0">{{ $stats['partnership_proposals_total'] ?? 0 }}</h4>
                                    <small class="text-muted">All submissions</small>
                                </div>
                                <div class="avatar-lg bg-light-primary rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-handshake text-primary" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Pending review</p>
                                    <h4 class="mb-0">{{ $stats['partnership_proposals_pending'] ?? 0 }}</h4>
                                    <small class="text-warning">
                                        <i class="ti ti-clock"></i> Submitted
                                    </small>
                                </div>
                                <div class="avatar-lg bg-light-warning rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-hourglass text-warning" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted mb-1 small">Approved partnerships</p>
                                    <h4 class="mb-0">{{ $stats['partnership_proposals_approved'] ?? 0 }}</h4>
                                    <small class="text-success">
                                        <i class="ti ti-circle-check"></i> Progressing
                                    </small>
                                </div>
                                <div class="avatar-lg bg-light-success rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="ti ti-rosette-discount-check text-success" style="font-size: 26px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <p class="text-muted mb-1 small">Access Requests</p>
                            <h4 class="mb-0">{{ $stats['publication_requests_total'] ?? 0 }}</h4>
                            <small class="text-muted">All time</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <p class="text-muted mb-1 small">Pending</p>
                            <h4 class="mb-0">{{ $stats['publication_requests_pending'] ?? 0 }}</h4>
                            <small class="text-warning"><i class="ti ti-clock"></i> Awaiting review</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <p class="text-muted mb-1 small">Approved</p>
                            <h4 class="mb-0">{{ $stats['publication_requests_approved'] ?? 0 }}</h4>
                            <small class="text-success"><i class="ti ti-check"></i> Granted</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-2">
                    <div class="card border shadow-none mb-3">
                        <div class="card-body">
                            <p class="text-muted mb-1 small">Rejected</p>
                            <h4 class="mb-0">{{ $stats['publication_requests_rejected'] ?? 0 }}</h4>
                            <small class="text-danger"><i class="ti ti-x"></i> Declined</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-xl-4">
                    <div class="card border shadow-none mb-3 h-100">
                        <div class="card-body">
                            <p class="text-muted mb-2 small">Most Requested Publications</p>
                            @forelse($mostRequestedPublications ?? [] as $publication)
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small text-truncate me-2">{{ $publication->title }}</span>
                                    <span class="badge bg-primary">{{ $publication->request_count }}</span>
                                </div>
                            @empty
                                <span class="text-muted small">No requests yet</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12 col-xl-6">
                    <div class="card border shadow-none">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h6 class="mb-0">Recruitment notifications</h6>
                                    <small class="text-muted">Latest applications &amp; pipeline updates</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-sm btn-light-primary">
                                        <i class="ti ti-briefcase me-1"></i> Jobs
                                    </a>
                                    <a href="{{ route('admin.recruitment.applications.index') }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="ti ti-list me-1"></i> All applications
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div class="list-group list-group-flush">
                                @forelse($recentRecruitmentApplications ?? [] as $recApp)
                                    <a href="{{ route('admin.recruitment.applications.show', $recApp) }}"
                                        class="list-group-item list-group-item-action px-0 border-0 border-bottom">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="avtar avtar-s rounded-circle text-primary bg-light-primary d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="ti ti-file-text"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3 overflow-hidden">
                                                <div class="d-flex justify-content-between align-items-start gap-2">
                                                    <h6 class="mb-1 text-truncate">{{ $recApp->name }}</h6>
                                                    <span class="text-muted small text-nowrap flex-shrink-0">
                                                        {{ $recApp->created_at?->diffForHumans() }}
                                                    </span>
                                                </div>
                                                <p class="mb-1 small text-muted text-truncate">
                                                    {{ $recApp->job?->title ?? 'Job' }}
                                                </p>
                                                <span
                                                    class="badge {{ \App\Models\RecruitmentApplication::statusBadgeClass($recApp->status) }}">
                                                    {{ \App\Models\RecruitmentApplication::statusLabels()[$recApp->status] ?? ucfirst($recApp->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="ti ti-inbox fs-1 d-block mb-2 opacity-50"></i>
                                        <p class="mb-2">No applications yet.</p>
                                        <a href="{{ route('admin.recruitment.jobs.index') }}"
                                            class="btn btn-sm btn-outline-primary">Manage job postings</a>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-xl-6">
                    <div class="card border shadow-none">
                        <div class="card-header bg-transparent border-0 pb-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Users activity</h6>
                                <small class="text-muted">Online now and last login</small>
                            </div>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-link p-0">
                                View users <i class="ti ti-arrow-right"></i>
                            </a>
                        </div>
                        <div class="card-body pt-3">
                            <div class="list-group list-group-flush">
                                @forelse($activeUsers ?? [] as $user)
                                    <div class="list-group-item px-0 border-0 border-bottom">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div class="overflow-hidden">
                                                <div class="fw-semibold text-truncate">{{ $user->name }}</div>
                                                <div class="small text-muted text-truncate">{{ $user->email }}</div>
                                            </div>
                                            @if($user->is_online)
                                                <span class="badge bg-success">Online</span>
                                            @else
                                                <span class="badge bg-secondary">Offline</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted mt-1">
                                            Last login:
                                            {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                                            @if($user->last_seen_at)
                                                <span class="ms-2">Seen: {{ $user->last_seen_at->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="ti ti-users fs-1 d-block mb-2 opacity-50"></i>
                                        <p class="mb-0">No users to display.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-xl-6">
                    <div class="card border shadow-none">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h6 class="mb-0">Partnership proposals</h6>
                                    <small class="text-muted">Latest submissions from potential partners</small>
                                </div>
                                <a href="{{ route('admin.partnership-proposals.index') }}" class="btn btn-sm btn-primary">
                                    <i class="ti ti-list me-1"></i> All proposals
                                </a>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div class="list-group list-group-flush">
                                @forelse($recentPartnershipProposals ?? [] as $proposal)
                                    <a href="{{ route('admin.partnership-proposals.show', $proposal) }}"
                                       class="list-group-item list-group-item-action px-0 border-0 border-bottom">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                <div class="avtar avtar-s rounded-circle text-warning bg-light-warning d-flex align-items-center justify-content-center"
                                                     style="width: 40px; height: 40px;">
                                                    <i class="ti ti-handshake"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3 overflow-hidden">
                                                <div class="d-flex justify-content-between align-items-start gap-2">
                                                    <h6 class="mb-1 text-truncate">{{ $proposal->full_name }}</h6>
                                                    <span class="text-muted small text-nowrap flex-shrink-0">
                                                        {{ $proposal->created_at?->diffForHumans() }}
                                                    </span>
                                                </div>
                                                <p class="mb-1 small text-muted text-truncate">
                                                    {{ $proposal->organization_name }}
                                                </p>
                                                <span class="badge {{ \App\Models\PartnershipProposal::statusBadgeClass($proposal->status) }}">
                                                    {{ \App\Models\PartnershipProposal::statusLabels()[$proposal->status] ?? ucfirst($proposal->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="text-center text-muted py-4">
                                        <i class="ti ti-inbox fs-1 d-block mb-2 opacity-50"></i>
                                        <p class="mb-0">No partnership proposals yet.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Section -->
            <div class="row">
                <!-- Website Views (Last 7 Days) -->
                <div class="col-md-12 col-xl-6 mb-4">
                    <div class="card border shadow-none">
                        <div class="card-header bg-transparent border-0 pb-0 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Website Views (Last 7 Days)</h6>
                            <small class="text-muted">Unique page loads per day</small>
                        </div>
                        <div class="card-body">
                            <div id="visitor-chart"
                                 data-labels='@json($viewsLabels ?? [])'
                                 data-data='@json($viewsData ?? [])'></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Blog Posts -->
                <div class="col-md-12 col-xl-6 mb-4">
                    <div class="card border shadow-none">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Recent Blog Posts</h6>
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-sm btn-link p-0">
                                    View All <i class="ti ti-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @forelse($recentBlogs as $blog)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                @if($blog->featured_image)
                                    <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" 
                                         class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="ti ti-article text-muted"></i>
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($blog->title, 40) }}</h6>
                                    <small class="text-muted">
                                        <i class="ti ti-user"></i> {{ $blog->user->name ?? 'N/A' }}
                                        <span class="ms-2">
                                            @if($blog->is_published)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="badge bg-secondary">Draft</span>
                                            @endif
                                        </span>
                                    </small>
                                </div>
                                <a href="{{ route('admin.blog.edit', $blog) }}" class="btn btn-sm btn-link p-0">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </div>
                            @empty
                            <p class="text-muted text-center py-3 mb-0">No blog posts yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="dashboardShortcutsOffcanvas"
        aria-labelledby="dashboardShortcutsOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="dashboardShortcutsOffcanvasLabel">Dashboard Shortcuts</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <p class="text-muted mb-3">Quick access to the actions you use most.</p>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.blog.create') }}" class="btn btn-light-info text-start">
                    <i class="ti ti-plus me-2"></i> Write Blog Post
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="btn btn-light-success text-start">
                    <i class="ti ti-photo me-2"></i> Manage Gallery
                </a>
                <a href="{{ route('admin.recruitment.applications.index') }}" class="btn btn-light-primary text-start">
                    <i class="ti ti-file-text me-2"></i> Applications
                </a>
                <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-light-secondary text-start">
                    <i class="ti ti-briefcase me-2"></i> Job Postings
                </a>
                <a href="{{ route('admin.partnership-proposals.index') }}" class="btn btn-light-warning text-start">
                    <i class="ti ti-handshake me-2"></i> Partnership Proposals
                </a>
            </div>
            <div class="text-end mt-3">
                <button class="btn btn-light-danger btn-sm" data-bs-dismiss="offcanvas">Close</button>
            </div>
        </div>
    </div>

    @if(($shortlistedApplications ?? collect())->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.shortlisted-toast').forEach(function (el) {
                    if (window.bootstrap && window.bootstrap.Toast) {
                        new window.bootstrap.Toast(el).show();
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
