<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-10 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">{{ $report->title }}</h5>
                    <p class="text-muted mb-0">Publication details</p>
                </div>
                <div class="d-flex gap-2">
                    @if($report->file_path)
                        <a href="{{ route('admin.reports.view-document', $report) }}" target="_blank" class="btn btn-primary">
                            <i class="ti ti-eye me-1"></i> View Document
                        </a>
                    @endif
                    <a href="{{ route('admin.reports.edit', $report) }}" class="btn btn-info">Edit</a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4"><small class="text-muted d-block">Status</small><strong>{{ ucfirst($report->status) }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Category</small><strong>{{ $report->category_label }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Publication Date</small><strong>{{ $report->published_date?->format('M d, Y') ?? 'N/A' }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Access Requests</small><strong>{{ $report->request_count }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">Downloads</small><strong>{{ $report->download_count }}</strong></div>
                        <div class="col-md-4"><small class="text-muted d-block">File Size</small><strong>{{ $report->file_size ?? 'N/A' }}</strong></div>
                    </div>
                    @if($report->description)
                        <hr>
                        <h6>Description</h6>
                        <p>{{ $report->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
