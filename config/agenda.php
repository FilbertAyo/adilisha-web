<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Adilisha Agenda 2049 Document
    |--------------------------------------------------------------------------
    |
    | Configuration for the secure, streamed flipbook document. The PDF lives
    | on a non-public disk so it cannot be hot-linked or downloaded directly;
    | it is served exclusively through the AgendaDocumentController route.
    |
    */

    // Filesystem disk that stores the source PDF (see config/filesystems.php).
    'document_disk' => env('AGENDA_DOCUMENT_DISK', 'local'),

    // Path to the PDF relative to the configured disk root.
    'document_path' => env('AGENDA_DOCUMENT_PATH', 'documents/adilisha-agenda-2049.pdf'),

    // Friendly file name presented to the browser / download.
    'document_name' => env('AGENDA_DOCUMENT_NAME', 'Adilisha Agenda 2049.pdf'),

    /*
    |--------------------------------------------------------------------------
    | Hot-link Protection
    |--------------------------------------------------------------------------
    |
    | When enabled, the document stream only responds to same-origin requests
    | (matching Referer host). This is a best-effort deterrent against direct
    | URL sharing and embedding on third-party sites; it is not a substitute
    | for authentication. Disable if you need to embed the viewer elsewhere.
    |
    */

    'restrict_to_same_origin' => (bool) env('AGENDA_RESTRICT_SAME_ORIGIN', true),

];
