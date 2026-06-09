<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Secure Access Link Expiry
    |--------------------------------------------------------------------------
    |
    | Default number of days a secure download link remains valid after approval.
    |
    */

    'access_link_expiry_days' => (int) env('PUBLICATION_ACCESS_LINK_EXPIRY_DAYS', 7),

    /*
    |--------------------------------------------------------------------------
    | Request Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Maximum access requests a single email address may submit per day.
    |
    */

    'max_requests_per_email_per_day' => (int) env('PUBLICATION_MAX_REQUESTS_PER_EMAIL_PER_DAY', 5),

    /*
    |--------------------------------------------------------------------------
    | Document Storage
    |--------------------------------------------------------------------------
    */

    'document_disk' => 'local',

    'document_directory' => 'publications/documents',

    'access_document_directory' => 'publications/access-documents',

    'thumbnail_directory' => 'reports/thumbnails',

];
