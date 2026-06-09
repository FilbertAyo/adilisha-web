<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\PublicationAccessService;
use Illuminate\Support\Facades\Storage;

class PublicationAccessController extends Controller
{
    public function __construct(
        private PublicationAccessService $accessService
    ) {}

    public function openDownload(Report $report)
    {
        abort_unless(
            $report->status === Report::STATUS_PUBLISHED && $report->isOpen(),
            404
        );

        if (! $report->documentExists()) {
            return view('publications.access-invalid', [
                'reason' => 'The requested document could not be found.',
            ]);
        }

        $report->incrementDownloads();

        $disk = Storage::disk(config('publications.document_disk'));

        return $disk->download($report->file_path, basename($report->file_path));
    }

    public function download(string $token)
    {
        $accessToken = $this->accessService->findValidToken($token);

        if (! $accessToken) {
            return view('publications.access-invalid', [
                'reason' => 'This access link is invalid, expired, or has been revoked.',
            ]);
        }

        $accessRequest = $accessToken->accessRequest;

        if (! $accessRequest || ! $accessRequest->documentExists()) {
            return view('publications.access-invalid', [
                'reason' => 'The requested document could not be found.',
            ]);
        }

        $this->accessService->recordDownload($accessToken);

        $disk = Storage::disk($accessRequest->documentDisk());

        return $disk->download($accessRequest->documentPath(), $accessRequest->documentName());
    }

    public function view(string $token)
    {
        $accessToken = $this->accessService->findValidToken($token);

        if (! $accessToken) {
            return view('publications.access-invalid', [
                'reason' => 'This access link is invalid, expired, or has been revoked.',
            ]);
        }

        $accessRequest = $accessToken->accessRequest;

        if (! $accessRequest || ! $accessRequest->documentExists()) {
            return view('publications.access-invalid', [
                'reason' => 'The requested document could not be found.',
            ]);
        }

        $this->accessService->recordDownload($accessToken);

        $disk = Storage::disk($accessRequest->documentDisk());

        return response()->file($disk->path($accessRequest->documentPath()), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$accessRequest->documentName().'"',
        ]);
    }
}
