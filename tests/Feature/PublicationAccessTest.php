<?php

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\patch;
use function Pest\Laravel\post;

use App\Mail\PublicationAccessApprovedMail;
use App\Models\PublicationAccessRequest;
use App\Models\PublicationAccessToken;
use App\Models\PublicationCategory;
use App\Models\Report;
use App\Models\User;
use App\Services\PublicationAccessService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('local');
    Storage::fake('public');
});

function makePublishedReport(array $overrides = []): Report
{
    Storage::disk('local')->put('publications/documents/test.pdf', '%PDF-1.4 test');

    return Report::create(array_merge([
        'title' => 'Annual Report 2025',
        'description' => 'Test publication',
        'file_path' => 'publications/documents/test.pdf',
        'file_size' => '1 KB',
        'year' => '2025',
        'category' => 'annual',
        'publication_category_id' => PublicationCategory::where('slug', 'annual')->value('id'),
        'status' => Report::STATUS_PUBLISHED,
        'published_date' => now(),
    ], $overrides));
}

it('shows only published reports on the public catalog', function () {
    makePublishedReport();
    makePublishedReport(['title' => 'Draft Report', 'status' => Report::STATUS_DRAFT]);

    $response = get(route('resources.reports'));

    $response->assertOk();
    $response->assertSee('Annual Report 2025');
    $response->assertDontSee('Draft Report');
});

it('blocks the legacy public download route', function () {
    $report = makePublishedReport();

    get("/reports/{$report->id}/download")->assertNotFound();
});

it('creates a pending access request from the public form', function () {
    Mail::fake();
    $report = makePublishedReport();

    $response = post(route('publications.request-access', $report), [
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Academic research for my thesis',
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $request = PublicationAccessRequest::first();
    expect($request)->not->toBeNull();
    expect($request->status)->toBe(PublicationAccessRequest::STATUS_PENDING);
    expect($request->request_number)->toStartWith('PAR-');
});

it('rejects access requests for draft publications', function () {
    $report = makePublishedReport(['status' => Report::STATUS_DRAFT]);

    post(route('publications.request-access', $report), [
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'country' => 'Kenya',
        'message' => 'Academic research',
    ])->assertRedirect()->assertSessionHas('error');
});

it('approves a request and sends a secure access email', function () {
    Mail::fake();

    $admin = User::factory()->create();
    $report = makePublishedReport();
    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-00001',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_PENDING,
    ]);

    app(PublicationAccessService::class)->approveRequest($accessRequest, $admin->id, 7);

    expect($accessRequest->fresh()->status)->toBe(PublicationAccessRequest::STATUS_APPROVED);
    expect(PublicationAccessToken::count())->toBe(1);
    Mail::assertSent(PublicationAccessApprovedMail::class);
});

it('allows download through a valid secure token', function () {
    $report = makePublishedReport();
    $plainToken = PublicationAccessToken::generatePlainToken();

    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-00002',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_APPROVED,
    ]);

    PublicationAccessToken::create([
        'publication_access_request_id' => $accessRequest->id,
        'report_id' => $report->id,
        'token_hash' => hash('sha256', $plainToken),
        'expires_at' => now()->addDay(),
    ]);

    get(route('publications.access.download', ['token' => $plainToken]))
        ->assertOk()
        ->assertDownload('test.pdf');
});

it('blocks expired secure tokens', function () {
    $report = makePublishedReport();
    $plainToken = 'expired-token-value';

    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-00003',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_APPROVED,
    ]);

    PublicationAccessToken::create([
        'publication_access_request_id' => $accessRequest->id,
        'report_id' => $report->id,
        'token_hash' => hash('sha256', $plainToken),
        'expires_at' => now()->subMinute(),
    ]);

    get(route('publications.access.download', ['token' => $plainToken]))
        ->assertOk()
        ->assertSee('Access Unavailable');
});

it('blocks invalid secure tokens', function () {
    get(route('publications.access.download', ['token' => 'invalid-token']))
        ->assertOk()
        ->assertSee('Access Unavailable');
});

it('blocks revoked secure tokens', function () {
    $report = makePublishedReport();
    $plainToken = 'revoked-token-value';

    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-00005',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_APPROVED,
    ]);

    PublicationAccessToken::create([
        'publication_access_request_id' => $accessRequest->id,
        'report_id' => $report->id,
        'token_hash' => hash('sha256', $plainToken),
        'expires_at' => now()->addDay(),
        'revoked_at' => now(),
    ]);

    get(route('publications.access.download', ['token' => $plainToken]))
        ->assertOk()
        ->assertSee('Access Unavailable');
});

it('enforces daily rate limit per email address', function () {
    Mail::fake();
    config(['publications.max_requests_per_email_per_day' => 2]);

    $report = makePublishedReport();
    $payload = [
        'full_name' => 'Jane Doe',
        'email' => 'limited@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
    ];

    post(route('publications.request-access', $report), $payload)->assertRedirect()->assertSessionHas('success');
    post(route('publications.request-access', $report), $payload)->assertRedirect()->assertSessionHas('success');
    post(route('publications.request-access', $report), $payload)
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(PublicationAccessRequest::where('email', 'limited@example.com')->count())->toBe(2);
});

it('allows direct download of open published publications', function () {
    $report = makePublishedReport(['access_type' => Report::ACCESS_OPEN]);

    get(route('publications.download', $report->id))
        ->assertOk()
        ->assertDownload('test.pdf');

    expect($report->fresh()->download_count)->toBe(1);
});

it('blocks direct download of restricted publications', function () {
    $report = makePublishedReport(['access_type' => Report::ACCESS_RESTRICTED]);

    get(route('publications.download', $report->id))->assertNotFound();
});

it('blocks direct download of open but draft publications', function () {
    $report = makePublishedReport([
        'access_type' => Report::ACCESS_OPEN,
        'status' => Report::STATUS_DRAFT,
    ]);

    get(route('publications.download', $report->id))->assertNotFound();
});

it('serves the uploaded version when admin approves with an updated document', function () {
    Mail::fake();

    $admin = User::factory()->create();
    $report = makePublishedReport();
    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-01000',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_PENDING,
    ]);

    actingAs($admin)
        ->patch(route('admin.publication-access-requests.status', $accessRequest), [
            'status' => PublicationAccessRequest::STATUS_APPROVED,
            'expires_in_days' => 7,
            'document_source' => 'updated',
            'document' => UploadedFile::fake()->create('donor-version.pdf', 20, 'application/pdf'),
        ])
        ->assertRedirect();

    $accessRequest->refresh();
    expect($accessRequest->custom_document_path)->not->toBeNull();
    expect($accessRequest->custom_document_original_name)->toBe('donor-version.pdf');
    Storage::disk('local')->assertExists($accessRequest->custom_document_path);

    $plainToken = PublicationAccessToken::generatePlainToken();
    $accessRequest->tokens()->update(['revoked_at' => now()]);
    PublicationAccessToken::create([
        'publication_access_request_id' => $accessRequest->id,
        'report_id' => $report->id,
        'token_hash' => hash('sha256', $plainToken),
        'expires_at' => now()->addDay(),
    ]);

    get(route('publications.access.download', ['token' => $plainToken]))
        ->assertOk()
        ->assertDownload('donor-version.pdf');
});

it('serves the original document when admin approves with the same source', function () {
    Mail::fake();

    $admin = User::factory()->create();
    $report = makePublishedReport();
    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-01001',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_PENDING,
    ]);

    actingAs($admin)
        ->patch(route('admin.publication-access-requests.status', $accessRequest), [
            'status' => PublicationAccessRequest::STATUS_APPROVED,
            'expires_in_days' => 7,
            'document_source' => 'same',
        ])
        ->assertRedirect();

    expect($accessRequest->fresh()->custom_document_path)->toBeNull();

    $token = $accessRequest->fresh()->activeToken;
    $plain = 'same-doc-token';
    $token->update(['token_hash' => hash('sha256', $plain)]);

    get(route('publications.access.download', ['token' => $plain]))
        ->assertOk()
        ->assertDownload('test.pdf');
});

it('clears the custom document when reverting to the same source', function () {
    Mail::fake();

    $admin = User::factory()->create();
    $report = makePublishedReport();
    Storage::disk('local')->put('publications/access-documents/old.pdf', '%PDF-1.4 custom');

    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-01002',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_APPROVED,
        'custom_document_path' => 'publications/access-documents/old.pdf',
        'custom_document_original_name' => 'old.pdf',
        'custom_document_size' => '1 KB',
    ]);

    actingAs($admin)
        ->patch(route('admin.publication-access-requests.status', $accessRequest), [
            'status' => PublicationAccessRequest::STATUS_APPROVED,
            'expires_in_days' => 7,
            'document_source' => 'same',
        ])
        ->assertRedirect();

    expect($accessRequest->fresh()->custom_document_path)->toBeNull();
    Storage::disk('local')->assertMissing('publications/access-documents/old.pdf');
});

it('requires authentication for admin document access', function () {
    $report = makePublishedReport();

    get(route('admin.reports.view-document', $report))->assertRedirect('/login');
});

it('allows authenticated admin to view documents', function () {
    $admin = User::factory()->create();
    $report = makePublishedReport();

    actingAs($admin)
        ->get(route('admin.reports.view-document', $report))
        ->assertOk();
});

it('lets admin approve requests from the dashboard', function () {
    Mail::fake();

    $admin = User::factory()->create();
    $report = makePublishedReport();
    $accessRequest = PublicationAccessRequest::create([
        'request_number' => 'PAR-2026-00004',
        'report_id' => $report->id,
        'full_name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '+254700000000',
        'country' => 'Kenya',
        'message' => 'Research',
        'status' => PublicationAccessRequest::STATUS_PENDING,
    ]);

    actingAs($admin)
        ->patch(route('admin.publication-access-requests.status', $accessRequest), [
            'status' => PublicationAccessRequest::STATUS_APPROVED,
            'expires_in_days' => 7,
        ])
        ->assertRedirect();

    expect($accessRequest->fresh()->status)->toBe(PublicationAccessRequest::STATUS_APPROVED);
    Mail::assertSent(PublicationAccessApprovedMail::class);
});
