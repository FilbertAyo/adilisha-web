<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Partnership Proposal #{{ $proposal->id }}</h5>
                    <p class="text-muted mb-0">{{ $proposal->organization_name }}</p>
                </div>
                <div class="d-flex gap-2">
                    @if($proposal->proposal_document_path)
                        <a href="{{ route('admin.partnership-proposals.download-document', $proposal) }}" class="btn btn-primary">
                            <i class="ti ti-download me-1"></i> Download Document
                        </a>
                    @endif
                    <a href="{{ route('admin.partnership-proposals.index') }}" class="btn btn-secondary">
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

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Submitted By</small>
                            <strong>{{ $proposal->full_name }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $proposal->email }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Submitted</small>
                            <strong>{{ $proposal->created_at?->format('M d, Y h:i A') }}</strong>
                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('admin.partnership-proposals.status', $proposal) }}" method="POST" class="row g-3 align-items-end">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-5">
                            <label for="status" class="form-label small">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status', $proposal->status) === $status ? 'selected' : '' }}>
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-7">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Internal Notes <span class="text-muted small fw-normal">(only visible in admin)</span></h6>
                    <form action="{{ route('admin.partnership-proposals.notes', $proposal) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <textarea name="internal_notes" rows="4" class="form-control @error('internal_notes') is-invalid @enderror"
                            placeholder="Add notes for follow-up calls, decisions, timeline, etc.">{{ old('internal_notes', $proposal->internal_notes) }}</textarea>
                        @error('internal_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-outline-primary btn-sm mt-2">
                            <i class="ti ti-device-floppy me-1"></i> Save Notes
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Proposal Details</h6>
                    <div class="row g-3">
                        <div class="col-md-4"><small class="text-muted d-block">Phone</small><strong>{{ $proposal->phone }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Alternate Phone</small><strong>{{ $proposal->alternate_phone ?: 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Preferred Contact</small><strong>{{ $proposal->preferred_contact_method }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Organization</small><strong>{{ $proposal->organization_name }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Position/Title</small><strong>{{ $proposal->position_title }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Organization Type</small><strong>{{ $proposal->organization_type }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Website</small><strong>{{ $proposal->organization_website ?: 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Partnership Area</small><strong>{{ $proposal->partnership_area }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Duration</small><strong>{{ $proposal->partnership_duration }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Estimated Budget</small><strong>{{ $proposal->estimated_budget_value ?: 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Target Area</small><strong>{{ $proposal->target_geographic_area ?: 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Heard About Us</small><strong>{{ $proposal->heard_about_us }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Consent</small><strong>{{ $proposal->consent_given ? 'Given' : 'Not Given' }}</strong></div>
                    </div>

                    <hr>

                    <h6 class="mb-2">Address</h6>
                    <p class="mb-3">
                        {{ $proposal->street_address }}, {{ $proposal->city }}, {{ $proposal->region_state }}
                        {{ $proposal->postal_code ? '- '.$proposal->postal_code : '' }}, {{ $proposal->country }}
                    </p>

                    <h6 class="mb-2">Partnership Message</h6>
                    <div style="white-space: pre-wrap;" class="mb-3">{{ $proposal->proposal_message }}</div>

                    <h6 class="mb-2">Additional Comments</h6>
                    <div style="white-space: pre-wrap;">{{ $proposal->additional_comments ?: 'N/A' }}</div>
                </div>
            </div>

            @if($proposal->proposal_document_path && str_contains((string) $proposal->proposal_document_mime, 'pdf'))
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="mb-3">Document Preview (PDF)</h6>
                        <div class="ratio ratio-16x9" style="min-height: 700px;">
                            <iframe src="{{ route('admin.partnership-proposals.view-document', $proposal) }}"
                                    title="Proposal document"
                                    style="width: 100%; height: 100%; border: 1px solid #e9ecef; border-radius: 6px;"></iframe>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Review History</h6>
                    @forelse($reviewActivities as $activity)
                        @php
                            $changed = collect($activity->properties['attributes'] ?? [])->only(['status', 'internal_notes', 'reviewed_at']);
                        @endphp
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <strong>{{ $activity->causer?->name ?? 'Unknown user' }}</strong>
                                    <span class="text-muted">updated this proposal</span>
                                </div>
                                <small class="text-muted">{{ $activity->created_at?->format('M d, Y h:i A') }}</small>
                            </div>
                            @if($changed->isNotEmpty())
                                <div class="mt-2 small text-muted">
                                    Changes: {{ $changed->keys()->map(fn ($key) => str_replace('_', ' ', $key))->implode(', ') }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No review updates recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="text-end">
                <form action="{{ route('admin.partnership-proposals.destroy', $proposal) }}" method="POST" onsubmit="return confirm('Delete this proposal? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-1"></i> Delete Proposal
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
