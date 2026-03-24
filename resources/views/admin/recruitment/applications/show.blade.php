<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Application #{{ $application->id }}</h5>
                    <p class="text-muted mb-0">{{ $application->job?->title ?? 'Job' }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.recruitment.applications.download-cv', $application) }}" class="btn btn-primary">
                        <i class="ti ti-download me-1"></i> Download CV
                    </a>
                    <a href="{{ route('admin.recruitment.applications.index') }}" class="btn btn-secondary">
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

            <div class="alert alert-light border mb-3">
                <small class="text-muted d-block mb-1">Suggested pipeline</small>
                <span class="small">Submitted → Reviewed → Shortlisted → Interview → <strong>Hired</strong> or <strong>Rejected</strong></span>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Applicant</small>
                            <strong>{{ $application->name }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $application->email }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Submitted</small>
                            <strong>{{ $application->created_at?->format('M d, Y h:i A') }}</strong>
                        </div>
                    </div>

                    @if($application->hired_at)
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <small class="text-muted d-block">Hired</small>
                                <span class="badge bg-success">{{ $application->hired_at->format('M d, Y h:i A') }}</span>
                            </div>
                        </div>
                    @endif

                    <hr>

                    <div class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <form action="{{ route('admin.recruitment.applications.status', $application) }}" method="POST" class="row g-3 align-items-end">
                                @csrf
                                @method('PATCH')
                                <div class="col-md-5">
                                    <label for="status" class="form-label small">Status</label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" {{ old('status', $application->status) === $status ? 'selected' : '' }}>
                                                {{ $statusLabels[$status] ?? ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-7">
                                    <div id="hire-options" class="{{ old('status', $application->status) === 'hired' ? '' : 'd-none' }} mt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="close_job_listing" id="close_job_listing" value="1"
                                                   {{ old('close_job_listing') ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="close_job_listing">
                                                Close job listing (mark position filled, deactivate listing)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-1"></i> Update Status
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="col-md-4 text-end">
                            <form action="{{ route('admin.recruitment.applications.destroy', $application) }}" method="POST"
                                  onsubmit="return confirm('Delete this application? This will delete the stored CV file.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="ti ti-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Internal notes <span class="text-muted small fw-normal">(not visible to applicants)</span></h6>
                    <form action="{{ route('admin.recruitment.applications.notes', $application) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <textarea name="internal_notes" class="form-control @error('internal_notes') is-invalid @enderror" rows="4"
                                      placeholder="Interview feedback, reference checks, salary discussion, etc.">{{ old('internal_notes', $application->internal_notes) }}</textarea>
                            @error('internal_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-device-floppy me-1"></i> Save notes
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Application letter</h6>
                    <div style="white-space: pre-wrap;">{{ $application->cover_letter }}</div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Review history</h6>

                    @forelse($reviewActivities as $activity)
                        @php
                            $changed = collect($activity->properties['attributes'] ?? [])
                                ->only(['status', 'internal_notes', 'hired_at']);
                        @endphp
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <strong>{{ $activity->causer?->name ?? 'Unknown user' }}</strong>
                                    <span class="text-muted">updated this application</span>
                                </div>
                                <small class="text-muted">{{ $activity->created_at?->format('M d, Y h:i A') }}</small>
                            </div>

                            @if($changed->isNotEmpty())
                                <div class="mt-2 small text-muted">
                                    Changes:
                                    {{ $changed->keys()->map(fn ($key) => str_replace('_', ' ', $key))->implode(', ') }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No review updates recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="mb-3">CV (PDF)</h6>
                    <div class="ratio ratio-16x9" style="min-height: 700px;">
                        <iframe
                            src="{{ route('admin.recruitment.applications.view-cv', $application) }}"
                            title="CV PDF"
                            style="width: 100%; height: 100%; border: 1px solid #e9ecef; border-radius: 6px;"
                        ></iframe>
                    </div>
                    <div class="mt-2 text-muted small">
                        If the PDF does not display, use <a href="{{ route('admin.recruitment.applications.download-cv', $application) }}">Download CV</a>.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('status')?.addEventListener('change', function () {
            var box = document.getElementById('hire-options');
            if (!box) return;
            box.classList.toggle('d-none', this.value !== 'hired');
        });
    </script>
</x-app-layout>
