<x-app-layout>
    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-0">Publications Management</h5>
                    <p class="text-muted mb-0">Manage publications and gated document access</p>
                </div>
                <a href="{{ route('admin.reports.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Upload Publication
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="reportsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Requests</th>
                                    <th>Downloads</th>
                                    <th>Published</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reports as $report)
                                    <tr>
                                        <td>{{ $report->id }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($report->thumbnail_path)
                                                    <img src="{{ asset('storage/' . $report->thumbnail_path) }}"
                                                         alt="{{ $report->title }}"
                                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; margin-right: 12px;">
                                                @else
                                                    <i class="ti ti-file-type-pdf text-danger me-2" style="font-size: 24px;"></i>
                                                @endif
                                                <div>
                                                    <strong>{{ $report->title }}</strong>
                                                    @if($report->description)
                                                        <br><small class="text-muted">{{ Str::limit($report->description, 50) }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $report->category_label }}</span>
                                        </td>
                                        <td>
                                            @if($report->status === \App\Models\Report::STATUS_PUBLISHED)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="badge bg-secondary">Draft</span>
                                            @endif
                                            <br>
                                            @if($report->isOpen())
                                                <span class="badge bg-light text-dark mt-1"><i class="ti ti-lock-open"></i> Open</span>
                                            @else
                                                <span class="badge bg-light text-dark mt-1"><i class="ti ti-lock"></i> Restricted</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-primary">{{ $report->request_count }}</span></td>
                                        <td><span class="badge bg-secondary">{{ $report->download_count }}</span></td>
                                        <td>{{ $report->published_date ? $report->published_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if($report->file_path)
                                                    <a href="{{ route('admin.reports.view-document', $report) }}"
                                                       target="_blank"
                                                       class="btn btn-sm btn-success"
                                                       title="View PDF">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('admin.reports.edit', $report->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Edit">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="confirmDelete({{ $report->id }}, '{{ addslashes($report->title) }}')"
                                                        title="Delete">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No publications found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($reports->hasPages())
                        <div class="mt-3">
                            {{ $reports->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteReportTitle"></strong>?</p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmDelete(reportId, reportTitle) {
            document.getElementById('deleteReportTitle').textContent = reportTitle;
            document.getElementById('deleteForm').action = `/admin/reports/${reportId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        $(document).ready(function() {
            if ($.fn.DataTable) {
                $('#reportsTable').DataTable({
                    pageLength: 10,
                    order: [[0, 'desc']],
                    columnDefs: [
                        { orderable: false, targets: -1 }
                    ]
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
