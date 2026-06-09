<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicationAccessRequest;
use App\Services\PublicationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Activitylog\Models\Activity;

class PublicationAccessRequestController extends Controller
{
    public function __construct(
        private PublicationAccessService $accessService
    ) {}

    public function index(Request $request)
    {
        $query = PublicationAccessRequest::query()
            ->with(['report.publicationCategory'])
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('request_number', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $requests = $query->paginate(20)->withQueryString();
        $statuses = PublicationAccessRequest::pipelineStatuses();
        $statusLabels = PublicationAccessRequest::statusLabels();
        $latestReviewByRequest = [];

        $requestIds = $requests->getCollection()->pluck('id')->all();

        if (! empty($requestIds)) {
            $latestActivities = Activity::query()
                ->with('causer')
                ->where('subject_type', PublicationAccessRequest::class)
                ->whereIn('subject_id', $requestIds)
                ->where('description', 'updated')
                ->latest()
                ->get()
                ->unique('subject_id');

            $latestReviewByRequest = $latestActivities->keyBy('subject_id');
        }

        return view('admin.publication-access-requests.index', compact(
            'requests',
            'statuses',
            'statusLabels',
            'latestReviewByRequest'
        ));
    }

    public function show(PublicationAccessRequest $publicationAccessRequest)
    {
        $publicationAccessRequest->load([
            'report.publicationCategory',
            'reviewer',
            'tokens' => fn ($q) => $q->latest(),
        ]);

        $statuses = PublicationAccessRequest::pipelineStatuses();
        $statusLabels = PublicationAccessRequest::statusLabels();

        $reviewActivities = Activity::query()
            ->with('causer')
            ->where('subject_type', PublicationAccessRequest::class)
            ->where('subject_id', $publicationAccessRequest->id)
            ->where('description', 'updated')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.publication-access-requests.show', compact(
            'publicationAccessRequest',
            'statuses',
            'statusLabels',
            'reviewActivities'
        ));
    }

    public function updateStatus(Request $request, PublicationAccessRequest $publicationAccessRequest)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(PublicationAccessRequest::pipelineStatuses())],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:90'],
            'document_source' => ['nullable', Rule::in(['same', 'updated'])],
            'document' => [
                Rule::requiredIf(fn () => $request->input('document_source') === 'updated'),
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ]);

        $newStatus = $validated['status'];
        $reviewerId = (int) $request->user()->id;

        if ($newStatus === PublicationAccessRequest::STATUS_APPROVED) {
            $this->applyDocumentSource($request, $publicationAccessRequest);

            $this->accessService->approveRequest(
                $publicationAccessRequest,
                $reviewerId,
                $validated['expires_in_days'] ?? null
            );
        } elseif ($newStatus === PublicationAccessRequest::STATUS_REJECTED) {
            $this->accessService->rejectRequest($publicationAccessRequest, $reviewerId);
        } else {
            $publicationAccessRequest->update([
                'status' => $newStatus,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.publication-access-requests.show', $publicationAccessRequest)
            ->with('success', 'Request status updated successfully.');
    }

    public function updateNotes(Request $request, PublicationAccessRequest $publicationAccessRequest)
    {
        $validated = $request->validate([
            'internal_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $publicationAccessRequest->update([
            'internal_notes' => $validated['internal_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.publication-access-requests.show', $publicationAccessRequest)
            ->with('success', 'Internal notes saved.');
    }

    public function resendAccessLink(Request $request, PublicationAccessRequest $publicationAccessRequest)
    {
        $validated = $request->validate([
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:90'],
        ]);

        if ($publicationAccessRequest->status !== PublicationAccessRequest::STATUS_APPROVED) {
            return redirect()
                ->back()
                ->with('error', 'Only approved requests can receive access links.');
        }

        $this->accessService->resendAccessLink(
            $publicationAccessRequest,
            $validated['expires_in_days'] ?? null
        );

        return redirect()
            ->route('admin.publication-access-requests.show', $publicationAccessRequest)
            ->with('success', 'A new secure access link has been sent to the requester.');
    }

    public function revokeToken(PublicationAccessRequest $publicationAccessRequest)
    {
        $publicationAccessRequest->tokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        return redirect()
            ->route('admin.publication-access-requests.show', $publicationAccessRequest)
            ->with('success', 'Active access links have been revoked.');
    }

    public function downloadCustomDocument(PublicationAccessRequest $publicationAccessRequest)
    {
        $disk = Storage::disk(config('publications.document_disk'));

        if (! $publicationAccessRequest->custom_document_path || ! $disk->exists($publicationAccessRequest->custom_document_path)) {
            return redirect()
                ->back()
                ->with('error', 'No custom document is attached to this request.');
        }

        return $disk->download(
            $publicationAccessRequest->custom_document_path,
            $publicationAccessRequest->custom_document_original_name ?: basename($publicationAccessRequest->custom_document_path)
        );
    }

    private function applyDocumentSource(Request $request, PublicationAccessRequest $publicationAccessRequest): void
    {
        $disk = Storage::disk(config('publications.document_disk'));
        $source = $request->input('document_source', 'same');

        if ($source === 'updated' && $request->hasFile('document')) {
            if ($publicationAccessRequest->custom_document_path) {
                $disk->delete($publicationAccessRequest->custom_document_path);
            }

            $file = $request->file('document');
            $fileName = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs(config('publications.access_document_directory'), $fileName, config('publications.document_disk'));

            $publicationAccessRequest->update([
                'custom_document_path' => $path,
                'custom_document_original_name' => $file->getClientOriginalName(),
                'custom_document_size' => $this->formatFileSize($file->getSize()),
            ]);

            return;
        }

        if ($source === 'same' && $publicationAccessRequest->custom_document_path) {
            $disk->delete($publicationAccessRequest->custom_document_path);

            $publicationAccessRequest->update([
                'custom_document_path' => null,
                'custom_document_original_name' => null,
                'custom_document_size' => null,
            ]);
        }
    }

    private function formatFileSize($bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        }

        return $bytes.' bytes';
    }
}
