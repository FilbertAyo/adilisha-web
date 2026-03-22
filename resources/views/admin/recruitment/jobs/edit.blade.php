<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Edit Recruitment Job</h5>
                    <p class="text-muted mb-0">{{ $job->title }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.recruitment.jobs.show', $job) }}" class="btn btn-success">
                        <i class="ti ti-eye me-1"></i> View
                    </a>
                    <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-secondary">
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

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.recruitment.jobs.update', $job) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                       id="title" name="title" value="{{ old('title', $job->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                       id="slug" name="slug" value="{{ old('slug', $job->slug) }}">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror"
                                       id="location" name="location" value="{{ old('location', $job->location) }}">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="employment_type" class="form-label">Employment Type</label>
                                <input type="text" class="form-control @error('employment_type') is-invalid @enderror"
                                       id="employment_type" name="employment_type" value="{{ old('employment_type', $job->employment_type) }}">
                                @error('employment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="deadline" class="form-label">Deadline</label>
                                <input type="date" class="form-control @error('deadline') is-invalid @enderror"
                                       id="deadline" name="deadline"
                                       value="{{ old('deadline', $job->deadline ? $job->deadline->format('Y-m-d') : '') }}">
                                @error('deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="10">{{ old('description', $job->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', $job->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active (visible on recruitment portal)
                            </label>
                        </div>

                        @if($job->position_filled_at)
                            <div class="alert alert-warning py-2 mb-3">
                                <small class="d-block text-muted mb-1">Position marked filled</small>
                                <strong>{{ $job->position_filled_at->format('M d, Y h:i A') }}</strong>
                                <div class="form-check mt-2 mb-0">
                                    <input class="form-check-input" type="checkbox" id="reopen_position" name="reopen_position" value="1"
                                           {{ old('reopen_position') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="reopen_position">
                                        Reopen for applications (clear filled date)
                                    </label>
                                </div>
                            </div>
                        @else
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="mark_position_filled" name="mark_position_filled" value="1"
                                       {{ old('mark_position_filled') ? 'checked' : '' }}>
                                <label class="form-check-label" for="mark_position_filled">
                                    Mark position as filled (stop accepting new applications on the public recruitment portal)
                                </label>
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i> Save Changes
                            </button>
                            <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

