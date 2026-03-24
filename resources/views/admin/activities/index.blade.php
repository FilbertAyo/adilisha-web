<x-app-layout>
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="mb-0">Admin Activity Log</h5>
                            <small class="text-muted">Track who did what in the admin panel</small>
                        </div>
                        <form method="GET" class="d-flex gap-2">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Search activity...">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>When</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Route</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activities as $activity)
                                    <tr>
                                        <td class="text-nowrap">{{ $activity->created_at?->format('M d, Y h:i A') }}</td>
                                        <td>{{ $activity->causer?->name ?? 'System' }}</td>
                                        <td>{{ $activity->description }}</td>
                                        <td class="text-muted">
                                            {{ $activity->properties['route_name'] ?? ($activity->properties['path'] ?? '-') }}
                                        </td>
                                        <td class="text-muted">{{ $activity->properties['ip'] ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No admin activities logged yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $activities->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
