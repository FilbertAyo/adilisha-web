<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Response;

class AgendaDocumentController extends Controller
{
    /**
     * Stream the Adilisha Agenda 2049 PDF inline.
     *
     * The file is stored on a non-public disk and served only through this
     * route, which keeps the direct file URL hidden, applies best-effort
     * hot-link protection, and exposes a single hook for future access
     * tracking / analytics.
     *
     * BinaryFileResponse automatically honours HTTP Range requests, which is
     * what allows PDF.js to fetch the document progressively (page on demand)
     * instead of downloading the whole file up front.
     */
    public function stream(Request $request): Response
    {
        $this->guardAgainstHotlinking($request);

        $disk = Storage::disk(config('agenda.document_disk'));
        $path = config('agenda.document_path');

        abort_unless($disk->exists($path), 404, 'The requested document is unavailable.');

        $this->recordAccess($request);

        $response = new BinaryFileResponse(
            $disk->path($path),
            Response::HTTP_OK,
            [],
            false,
            HeaderUtils::DISPOSITION_INLINE
        );

        $response->headers->set('Content-Type', 'application/pdf');
        $response->setContentDisposition(
            HeaderUtils::DISPOSITION_INLINE,
            config('agenda.document_name')
        );

        // Allow the browser/CDN to cache, but mark private so shared caches
        // do not retain the document, and discourage MIME sniffing.
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->setPrivate();
        $response->setMaxAge(3600);

        return $response;
    }

    /**
     * Best-effort, same-origin only protection against direct linking.
     *
     * This is intentionally lightweight: it blocks the most common case of a
     * shared/hot-linked URL while still allowing the in-page viewer (and its
     * Range requests) to work. It is not a replacement for authentication.
     */
    protected function guardAgainstHotlinking(Request $request): void
    {
        if (! config('agenda.restrict_to_same_origin')) {
            return;
        }

        $referer = $request->headers->get('referer');

        // Direct navigation (no referer) is allowed so the document can still
        // be opened in a new tab; only cross-origin referers are rejected.
        if ($referer === null || $referer === '') {
            return;
        }

        $refererHost = parse_url($referer, PHP_URL_HOST);

        abort_if(
            $refererHost !== null && $refererHost !== $request->getHost(),
            403,
            'Direct access to this document is not permitted.'
        );
    }

    /**
     * Extension point for document access tracking and analytics.
     *
     * Wire up your analytics here (e.g. a page-view model, activity log, or
     * external analytics service). Kept deliberately minimal so it can be
     * extended without touching the streaming logic above.
     */
    protected function recordAccess(Request $request): void
    {
        // Example integration (uncomment and adapt as needed):
        //
        // activity('agenda-document')
        //     ->withProperties([
        //         'ip' => $request->ip(),
        //         'user_agent' => $request->userAgent(),
        //         'is_range_request' => $request->headers->has('range'),
        //     ])
        //     ->log('Agenda 2049 document accessed');
    }
}
