<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-10 mx-auto">
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Edit Publication</h5>
                        <p class="text-muted mb-0">Update publication information</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Back to Publications
                    </a>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Validation Error:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $report->title) }}" required>
                                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $report->description) }}</textarea>
                                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="file" class="form-label">Document File (PDF)</label>
                                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf">
                                    <small class="text-muted">Leave empty to keep current file. Max size: 10MB</small>
                                    @if($report->file_path)
                                        <div class="mt-2 d-flex gap-2">
                                            <a href="{{ route('admin.reports.view-document', $report) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-eye me-1"></i> View Current PDF ({{ $report->file_size }})
                                            </a>
                                            <a href="{{ route('admin.reports.download-document', $report) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="ti ti-download me-1"></i> Download
                                            </a>
                                        </div>
                                    @endif
                                    @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="thumbnail" class="form-label">Cover Image / Thumbnail</label>
                                    <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewThumbnail(this)">
                                    @if($report->thumbnail_path)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $report->thumbnail_path) }}" alt="Current thumbnail" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #ddd;">
                                        </div>
                                    @endif
                                    <div id="thumbnailPreview" class="mt-2" style="display: none;">
                                        <img id="thumbnailImg" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #ddd;">
                                    </div>
                                    @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="highlights" class="form-label">Key Highlights</label>
                                    <input type="text" class="form-control @error('highlights') is-invalid @enderror" id="highlights" name="highlights"
                                           value="{{ old('highlights', is_array($report->highlights) ? implode(', ', $report->highlights) : '') }}">
                                    @error('highlights')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="publication_category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-select @error('publication_category_id') is-invalid @enderror" id="publication_category_id" name="publication_category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('publication_category_id', $report->publication_category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('publication_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="published" {{ old('status', $report->status) === 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="draft" {{ old('status', $report->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="access_type" class="form-label">Access Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('access_type') is-invalid @enderror" id="access_type" name="access_type" required>
                                        <option value="restricted" {{ old('access_type', $report->access_type) === 'restricted' ? 'selected' : '' }}>Restricted (request required)</option>
                                        <option value="open" {{ old('access_type', $report->access_type) === 'open' ? 'selected' : '' }}>Open (direct download)</option>
                                    </select>
                                    <small class="text-muted">Restricted documents require an approved access request. Open documents can be downloaded directly.</small>
                                    @error('access_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="year" class="form-label">Year</label>
                                    <input type="text" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', $report->year) }}" maxlength="4">
                                    @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <label for="published_date" class="form-label">Publication Date</label>
                                    <input type="date" class="form-control @error('published_date') is-invalid @enderror" id="published_date" name="published_date"
                                           value="{{ old('published_date', $report->published_date ? $report->published_date->format('Y-m-d') : '') }}">
                                    @error('published_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $report->is_featured) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">Featured Publication</label>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <small>
                                        <strong>Access Requests:</strong> {{ $report->request_count }}<br>
                                        <strong>Downloads:</strong> {{ $report->download_count }}<br>
                                        <strong>Created:</strong> {{ $report->created_at->format('M d, Y') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-check me-1"></i> Update Publication
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewThumbnail(input) {
            const preview = document.getElementById('thumbnailPreview');
            const img = document.getElementById('thumbnailImg');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
    @endpush
</x-app-layout>
