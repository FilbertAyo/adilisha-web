<div class="col-md-6">
    <label class="form-label">Interview Title</label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $interview?->title) }}" required>
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-6">
    <label class="form-label">Recruitment Job (optional)</label>
    <select name="recruitment_job_id" class="form-select @error('recruitment_job_id') is-invalid @enderror">
        <option value="">-- None --</option>
        @foreach($jobs as $job)
            <option value="{{ $job->id }}" @selected(old('recruitment_job_id', $interview?->recruitment_job_id) == $job->id)>
                {{ $job->title }}
            </option>
        @endforeach
    </select>
    @error('recruitment_job_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-3">
    <label class="form-label">Duration (minutes)</label>
    <input type="number" min="1" max="300" class="form-control @error('duration_minutes') is-invalid @enderror" name="duration_minutes"
           value="{{ old('duration_minutes', $interview?->duration_minutes ?? 30) }}" required>
    @error('duration_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-3">
    <label class="form-label">Max Attempts</label>
    <input type="number" min="1" max="5" class="form-control @error('max_attempts') is-invalid @enderror" name="max_attempts"
           value="{{ old('max_attempts', $interview?->max_attempts ?? 1) }}" required>
    @error('max_attempts') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-3">
    <label class="form-label">Starts At</label>
    <input type="datetime-local" class="form-control @error('starts_at') is-invalid @enderror" name="starts_at"
           value="{{ old('starts_at', $interview?->starts_at?->format('Y-m-d\TH:i')) }}">
    @error('starts_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-3">
    <label class="form-label">Ends At</label>
    <input type="datetime-local" class="form-control @error('ends_at') is-invalid @enderror" name="ends_at"
           value="{{ old('ends_at', $interview?->ends_at?->format('Y-m-d\TH:i')) }}">
    @error('ends_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-3">
    <div class="form-check mt-4">
        <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active"
               @checked(old('is_active', $interview?->is_active ?? false))>
        <label class="form-check-label" for="is_active">Active</label>
    </div>
</div>

<div class="col-md-3">
    <div class="form-check mt-4">
        <input class="form-check-input" type="checkbox" value="1" id="camera_required" name="camera_required"
               @checked(old('camera_required', $interview?->camera_required ?? true))>
        <label class="form-check-label" for="camera_required">Camera Required</label>
    </div>
</div>

