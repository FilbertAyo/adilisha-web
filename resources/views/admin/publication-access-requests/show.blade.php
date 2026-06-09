<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Access Request {{ $publicationAccessRequest->request_number }}</h5>
                    <p class="text-muted mb-0">{{ $publicationAccessRequest->report?->title }}</p>
                </div>
                <a href="{{ route('admin.publication-access-requests.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <small class="text-muted d-block">Applicant</small>
                            <strong>{{ $publicationAccessRequest->full_name }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $publicationAccessRequest->email }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Requested</small>
                            <strong>{{ $publicationAccessRequest->created_at?->format('M d, Y h:i A') }}</strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge {{ \App\Models\PublicationAccessRequest::statusBadgeClass($publicationAccessRequest->status) }}">
                                {{ $statusLabels[$publicationAccessRequest->status] ?? ucfirst($publicationAccessRequest->status) }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('admin.publication-access-requests.status', $publicationAccessRequest) }}" method="POST" class="row g-3 align-items-end" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-4">
                            <label for="status" class="form-label small">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ old('status', $publicationAccessRequest->status) === $status ? 'selected' : '' }}>
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="expires_in_days" class="form-label small">Link expiry (days, on approve)</label>
                            <input type="number" name="expires_in_days" id="expires_in_days" class="form-control"
                                   min="1" max="90" value="{{ old('expires_in_days', config('publications.access_link_expiry_days')) }}">
                        </div>

                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <label class="form-label small fw-semibold mb-2">Document to share <span class="text-muted fw-normal">(applies when approving)</span></label>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="document_source" id="document_source_same"
                                           value="same" {{ old('document_source', $publicationAccessRequest->hasCustomDocument() ? 'updated' : 'same') === 'same' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="document_source_same">
                                        Use the publication's current document
                                        <span class="text-muted small d-block">{{ $publicationAccessRequest->report?->title }}</span>
                                    </label>
                                </div>

                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="document_source" id="document_source_updated"
                                           value="updated" {{ old('document_source', $publicationAccessRequest->hasCustomDocument() ? 'updated' : 'same') === 'updated' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="document_source_updated">
                                        Upload an updated version for this requester
                                    </label>
                                </div>

                                <div class="mt-2" id="customDocumentWrapper">
                                    <input type="file" name="document" id="document" accept=".pdf"
                                           class="form-control @error('document') is-invalid @enderror">
                                    <small class="text-muted">PDF only. Max 10MB. Leave the previous file in place by keeping this empty when re-approving.</small>
                                    @error('document')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if($publicationAccessRequest->hasCustomDocument())
                                        <div class="mt-2 small">
                                            <i class="ti ti-file-type-pdf text-danger"></i>
                                            Current uploaded version:
                                            <a href="{{ route('admin.publication-access-requests.custom-document', $publicationAccessRequest) }}">
                                                {{ $publicationAccessRequest->custom_document_original_name }}
                                            </a>
                                            <span class="text-muted">({{ $publicationAccessRequest->custom_document_size }})</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Update Status
                            </button>
                        </div>
                    </form>

                    @if($publicationAccessRequest->status === \App\Models\PublicationAccessRequest::STATUS_APPROVED)
                        <hr>
                        <div class="d-flex gap-2 flex-wrap">
                            <form action="{{ route('admin.publication-access-requests.resend-link', $publicationAccessRequest) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="expires_in_days" value="{{ config('publications.access_link_expiry_days') }}">
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-mail me-1"></i> Resend Access Link
                                </button>
                            </form>
                            <form action="{{ route('admin.publication-access-requests.revoke-token', $publicationAccessRequest) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Revoke all active access links for this request?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="ti ti-ban me-1"></i> Revoke Active Links
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            @if($publicationAccessRequest->tokens->isNotEmpty())
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="mb-3">Access Tokens</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Created</th>
                                        <th>Expires</th>
                                        <th>Downloads</th>
                                        <th>Last Accessed</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($publicationAccessRequest->tokens as $token)
                                        <tr>
                                            <td>{{ $token->created_at?->format('M d, Y h:i A') }}</td>
                                            <td>{{ $token->expires_at?->format('M d, Y h:i A') }}</td>
                                            <td>{{ $token->download_count }}</td>
                                            <td>{{ $token->last_accessed_at?->format('M d, Y h:i A') ?? 'Never' }}</td>
                                            <td>
                                                @if($token->revoked_at)
                                                    <span class="badge bg-danger">Revoked</span>
                                                @elseif($token->expires_at?->isPast())
                                                    <span class="badge bg-secondary">Expired</span>
                                                @else
                                                    <span class="badge bg-success">Active</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Internal Notes <span class="text-muted small fw-normal">(only visible in admin)</span></h6>
                    <form action="{{ route('admin.publication-access-requests.notes', $publicationAccessRequest) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <textarea name="internal_notes" rows="4" class="form-control @error('internal_notes') is-invalid @enderror"
                            placeholder="Add notes about this request...">{{ old('internal_notes', $publicationAccessRequest->internal_notes) }}</textarea>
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
                    <h6 class="mb-3">Applicant Details</h6>
                    <div class="row g-3">
                        <div class="col-md-4"><small class="text-muted d-block">Phone</small><strong>{{ $publicationAccessRequest->phone ?: 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Country</small><strong>{{ $publicationAccessRequest->country }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Reviewed By</small><strong>{{ $publicationAccessRequest->reviewer?->name ?? 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Publication</small><strong>{{ $publicationAccessRequest->report?->title }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Category</small><strong>{{ $publicationAccessRequest->report?->category_label }}</strong></div>
                    </div>

                    <hr>

                    <h6 class="mb-2">Message</h6>
                    <div style="white-space: pre-wrap;">{{ $publicationAccessRequest->message }}</div>
                </div>
            </div>

            @if($reviewActivities->isNotEmpty())
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">Activity Log</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($reviewActivities as $activity)
                                <li class="list-group-item px-0">
                                    <div class="d-flex justify-content-between">
                                        <span>{{ $activity->causer?->name ?? 'System' }} updated this request</span>
                                        <small class="text-muted">{{ $activity->created_at?->diffForHumans() }}</small>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sameRadio = document.getElementById('document_source_same');
            var updatedRadio = document.getElementById('document_source_updated');
            var wrapper = document.getElementById('customDocumentWrapper');
            var fileInput = document.getElementById('document');

            function toggle() {
                var useUpdated = updatedRadio && updatedRadio.checked;
                if (wrapper) {
                    wrapper.style.display = useUpdated ? 'block' : 'none';
                }
                if (fileInput) {
                    fileInput.disabled = ! useUpdated;
                }
            }

            if (sameRadio) sameRadio.addEventListener('change', toggle);
            if (updatedRadio) updatedRadio.addEventListener('change', toggle);
            toggle();
        });
    </script>
    @endpush
</x-app-layout>
