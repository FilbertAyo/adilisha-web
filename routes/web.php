<?php

use App\Http\Controllers\Landing\ContactController;
use App\Http\Controllers\Landing\PartnershipController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

// SEO Routes
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

Route::get('/', function () {
    // Cache homepage data for 30 minutes (no gallery – homepage does not display it)
    $recentBlogs = \Illuminate\Support\Facades\Cache::remember('home.blogs', 1800, function () {
        return \App\Models\Blog::with('user')->published()->latest('published_at')->take(3)->get();
    });

    $stories = \Illuminate\Support\Facades\Cache::remember('home.stories', 1800, function () {
        return \App\Models\Story::published()->ordered()->take(3)->get();
    });

    // SEO data for homepage
    $seoMeta = [
        'title' => config('app.name').' - Empowering Youth Through STEM Education in Tanzania',
        'description' => 'Join Adilisha in empowering children—especially girls—with practical STEM skills through our VUTAMDOGO and CHOMOZA programs. Building a gender-neutral future in technology.',
        'keywords' => 'STEM education Tanzania, girls in STEM, youth empowerment, VUTAMDOGO, CHOMOZA, technology education, child development NGO',
    ];

    return view('welcome', compact('recentBlogs', 'stories', 'seoMeta'));
})->name('home');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Temporary SMTP/mail pipeline check.
// Only enabled for local/testing to avoid accidental email spam.
Route::get('/test', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    try {
        $data = [
            'name' => 'Test User',
            'email' => 'filbertayo09@gmail.com',
            'subject' => 'Test email',
            'message' => 'This is a test email sent via GET /test.',
        ];

        Mail::to('filbertayo09@gmail.com')->send(new ContactMail($data));

        return response('Test email sent to filbertayo09@gmail.com', 200);
    } catch (\Throwable $e) {
        return response('Mail error: '.$e->getMessage(), 500);
    }
})->name('test.email');

Route::get('/about-us', function () {
    return view('landing.about.about-us');
})->name('about-us');

Route::get('/our-team', function () {
    $teams = \Illuminate\Support\Facades\Cache::remember('teams_active', 3600, function () {
        return \App\Models\Team::active()->teamMembers()->ordered()->get();
    });

    return view('landing.about.team.team', compact('teams'));
})->name('our-team');

Route::get('/board-of-directors', function () {
    $boards = \Illuminate\Support\Facades\Cache::remember('boards_active', 3600, function () {
        return \App\Models\Team::active()->boardMembers()->ordered()->get();
    });

    return view('landing.about.team.board', compact('boards'));
})->name('board-of-directors');

Route::get('/our-team/{team:name}', function (\App\Models\Team $team) {
    abort_unless($team->active, 404);

    return view('landing.about.team.show', compact('team'));
})->name('our-team.show');

Route::get('/agenda-2049', function () {
    return view('landing.about.agenda');
})->name('agenda-2049');

// Secure inline stream of the Agenda 2049 PDF (powers the flipbook viewer).
Route::get('/agenda-2049/document', [\App\Http\Controllers\Landing\AgendaDocumentController::class, 'stream'])
    ->middleware('throttle:60,1')
    ->name('agenda-2049.document');

Route::get('/blog', [\App\Http\Controllers\Landing\BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [\App\Http\Controllers\Landing\BlogController::class, 'show'])->name('blog.show');

Route::get('/events', [\App\Http\Controllers\Landing\WorkshopController::class, 'index'])->name('events');
Route::get('/events/{slug}', [\App\Http\Controllers\Landing\WorkshopController::class, 'show'])->name('events.show');

Route::get('/partnership', [PartnershipController::class, 'index'])->name('partnership');
Route::post('/partnership', [PartnershipController::class, 'store'])->name('partnership.store');

Route::get('/donations', function () {
    return view('landing.donations.index');
})->name('donations');

Route::prefix('resources')->group(function () {
    Route::get('/career-opportunities', function () {
        return view('landing.resources.carrier');
    })->name('resources.carrier');

    Route::get('/recruit', [\App\Http\Controllers\Landing\RecruitmentController::class, 'index'])
        ->name('resources.recruit');
    Route::get('/recruit/{job:slug}', [\App\Http\Controllers\Landing\RecruitmentController::class, 'show'])
        ->name('resources.recruit.show');
    Route::post('/recruit/{job:slug}/apply', [\App\Http\Controllers\Landing\RecruitmentController::class, 'apply'])
        ->name('resources.recruit.apply');

    Route::get('/gallery', function () {
        $galleries = \App\Models\Gallery::active()->ordered()->get();

        return view('landing.resources.gallery', compact('galleries'));
    })->name('resources.gallery');

    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('resources.reports');

    Route::redirect('/publications', '/resources/reports')->name('resources.publications');
});

// Publications / Reports routes
Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

Route::post('/publications/{report}/request-access', [\App\Http\Controllers\PublicationAccessRequestController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('publications.request-access');

Route::get('/publications/access/{token}', [\App\Http\Controllers\PublicationAccessController::class, 'download'])
    ->name('publications.access.download');
Route::get('/publications/access/{token}/view', [\App\Http\Controllers\PublicationAccessController::class, 'view'])
    ->name('publications.access.view');

Route::get('/publications/{report}/download', [\App\Http\Controllers\PublicationAccessController::class, 'openDownload'])
    ->name('publications.download');

Route::prefix('what-we-do')->group(function () {
    Route::get('/stem-labs', function () {
        return view('landing.programs.stem-labs');
    })->name('what-we-do.stem-labs');

    Route::get('/stem-clubs', function () {
        return view('landing.programs.stem-clubs');
    })->name('what-we-do.stem-clubs');

    Route::get('/stem-podcast', function () {
        return view('landing.programs.stem-podcast');
    })->name('what-we-do.stem-podcast');

    Route::get('/teacher-training', function () {
        return view('landing.programs.teacher-training');
    })->name('what-we-do.teacher-training');

    Route::get('/stem-fellowship', function () {
        return view('landing.programs.stem-fellowship');
    })->name('what-we-do.stem-fellowship');
});

Route::prefix('impact')->group(function () {
    Route::get('/stories', [\App\Http\Controllers\StoryController::class, 'index'])->name('impact.stories');
    Route::get('/stories/{id}', [\App\Http\Controllers\StoryController::class, 'show'])->name('impact.stories.show');
});

Route::get('/dashboard', function () {
    // Statistics
    $stats = [
        'blogs_total' => \App\Models\Blog::count(),
        'blogs_published' => \App\Models\Blog::published()->count(),
        'gallery_total' => \App\Models\Gallery::count(),
        'gallery_active' => \App\Models\Gallery::active()->count(),
        'team_total' => \App\Models\Team::count(),
        'team_active' => \App\Models\Team::active()->count(),
        'users_total' => \App\Models\User::count(),
        'reports_total' => \App\Models\Report::count(),
        'workshops_total' => \App\Models\Workshop::count(),
        'workshops_upcoming' => \App\Models\Workshop::upcoming()->count(),
        'workshops_completed' => \App\Models\Workshop::completed()->count(),
        'stories_total' => \App\Models\Story::count(),
        'stories_published' => \App\Models\Story::published()->count(),
        'total_views' => \App\Models\PageView::count(),
        'recruitment_open_jobs' => \App\Models\RecruitmentJob::query()->active()->acceptingApplications()->count(),
        'recruitment_applications_total' => \App\Models\RecruitmentApplication::count(),
        'recruitment_pending' => \App\Models\RecruitmentApplication::query()->where('status', 'submitted')->count(),
        'recruitment_hired' => \App\Models\RecruitmentApplication::query()->where('status', 'hired')->count(),
        'partnership_proposals_total' => \App\Models\PartnershipProposal::count(),
        'partnership_proposals_pending' => \App\Models\PartnershipProposal::query()->where('status', 'submitted')->count(),
        'partnership_proposals_approved' => \App\Models\PartnershipProposal::query()->where('status', 'approved')->count(),
        'publications_total' => \App\Models\Report::count(),
        'publications_published' => \App\Models\Report::published()->count(),
        'publication_requests_total' => \App\Models\PublicationAccessRequest::count(),
        'publication_requests_pending' => \App\Models\PublicationAccessRequest::query()->where('status', 'pending')->count(),
        'publication_requests_approved' => \App\Models\PublicationAccessRequest::query()->where('status', 'approved')->count(),
        'publication_requests_rejected' => \App\Models\PublicationAccessRequest::query()->where('status', 'rejected')->count(),
    ];

    $mostRequestedPublications = \App\Models\Report::query()
        ->where('request_count', '>', 0)
        ->orderByDesc('request_count')
        ->limit(5)
        ->get();

    // Recent items
    $recentBlogs = \App\Models\Blog::with('user')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    $recentRecruitmentApplications = \App\Models\RecruitmentApplication::query()
        ->with('job')
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();

    $shortlistedApplications = \App\Models\RecruitmentApplication::query()
        ->with('job')
        ->where('status', 'shortlisted')
        ->orderByDesc('updated_at')
        ->limit(3)
        ->get();

    $recentPartnershipProposals = \App\Models\PartnershipProposal::query()
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();

    // Page views for the last 7 days (including today)
    $startDate = \Carbon\Carbon::now()->subDays(6)->startOfDay();

    $viewsRaw = \App\Models\PageView::selectRaw('DATE(created_at) as view_date, COUNT(*) as views_count')
        ->where('created_at', '>=', $startDate)
        ->groupBy('view_date')
        ->orderBy('view_date')
        ->pluck('views_count', 'view_date')
        ->toArray();

    $viewsLabels = [];
    $viewsData = [];

    for ($i = 0; $i < 7; $i++) {
        $date = \Carbon\Carbon::now()->subDays(6 - $i);
        $dateKey = $date->toDateString();

        $viewsLabels[] = $date->format('D');
        $viewsData[] = $viewsRaw[$dateKey] ?? 0;
    }

    $sessionActivitySub = \Illuminate\Support\Facades\DB::table('sessions')
        ->selectRaw('user_id, MAX(last_activity) as last_activity')
        ->whereNotNull('user_id')
        ->groupBy('user_id');

    $activeUsers = \App\Models\User::query()
        ->leftJoinSub($sessionActivitySub, 'session_activity', function ($join) {
            $join->on('users.id', '=', 'session_activity.user_id');
        })
        ->select('users.id', 'users.name', 'users.email', 'users.last_login_at')
        ->selectRaw('session_activity.last_activity as session_last_activity')
        ->orderByDesc('session_last_activity')
        ->orderByDesc('users.last_login_at')
        ->limit(8)
        ->get()
        ->map(function ($user) {
            $lastSeenAt = $user->session_last_activity
                ? \Carbon\Carbon::createFromTimestamp((int) $user->session_last_activity)
                : null;
            $isOnline = $lastSeenAt && $lastSeenAt->greaterThanOrEqualTo(now()->subMinutes(5));

            return (object) [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_online' => $isOnline,
                'last_seen_at' => $lastSeenAt,
                'last_login_at' => $user->last_login_at,
            ];
        });

    return view('dashboard', [
        'stats' => $stats,
        'recentBlogs' => $recentBlogs,
        'recentRecruitmentApplications' => $recentRecruitmentApplications,
        'shortlistedApplications' => $shortlistedApplications,
        'recentPartnershipProposals' => $recentPartnershipProposals,
        'mostRequestedPublications' => $mostRequestedPublications,
        'activeUsers' => $activeUsers,
        'viewsLabels' => $viewsLabels,
        'viewsData' => $viewsData,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/interview/demo', function () {
    return redirect()->route('home')
        ->with('info', 'Interview demo route has been replaced by secure magic-link interview access.');
})->name('interviews.demo');

Route::get('/interviews/access/{token}', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'magic'])
    ->name('interviews.magic');
Route::middleware('interview.session')->prefix('interviews/session/{session}')->group(function () {
    Route::get('/take', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'take'])->name('interviews.take');
    Route::post('/start', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'start'])->name('interviews.start');
    Route::post('/camera-verify', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'verifyCamera'])->name('interviews.camera.verify');
    Route::post('/questions/{question}/answer', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'saveAnswer'])->name('interviews.answer.save');
    Route::post('/heartbeat', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'heartbeat'])->name('interviews.heartbeat');
    Route::post('/submit', [\App\Http\Controllers\Interview\TakeInterviewController::class, 'submit'])->name('interviews.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Users Management
    Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\TrackAdminActivity::class)->group(function () {
        Route::get('activities', [\App\Http\Controllers\Admin\ActivityController::class, 'index'])->name('activities.index');

        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['create', 'edit', 'show']);
        Route::post('users/{user}/deactivate', [\App\Http\Controllers\Admin\UserController::class, 'deactivate'])->name('users.deactivate');

        // Admin Team Management
        Route::resource('team', \App\Http\Controllers\Admin\TeamController::class)->except(['create', 'edit', 'show']);
        Route::post('team/{team}/deactivate', [\App\Http\Controllers\Admin\TeamController::class, 'deactivate'])->name('team.deactivate');

        // Admin Gallery Management
        Route::resource('gallery', \App\Http\Controllers\Admin\GalleryController::class)->except(['create', 'edit', 'show']);
        Route::post('gallery/{gallery}/deactivate', [\App\Http\Controllers\Admin\GalleryController::class, 'deactivate'])->name('gallery.deactivate');

        // Admin Blog Management
        Route::resource('blog', \App\Http\Controllers\Admin\BlogController::class);

        // Admin Publications Management
        Route::get('reports/{report}/download-document', [\App\Http\Controllers\Admin\ReportController::class, 'downloadDocument'])
            ->name('reports.download-document');
        Route::get('reports/{report}/view-document', [\App\Http\Controllers\Admin\ReportController::class, 'viewDocument'])
            ->name('reports.view-document');
        Route::resource('reports', \App\Http\Controllers\Admin\ReportController::class);

        Route::prefix('publication-access-requests')->name('publication-access-requests.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'index'])
                ->name('index');
            Route::get('{publicationAccessRequest}', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'show'])
                ->name('show');
            Route::patch('{publicationAccessRequest}/status', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'updateStatus'])
                ->name('status');
            Route::patch('{publicationAccessRequest}/notes', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'updateNotes'])
                ->name('notes');
            Route::post('{publicationAccessRequest}/resend-link', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'resendAccessLink'])
                ->name('resend-link');
            Route::post('{publicationAccessRequest}/revoke-token', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'revokeToken'])
                ->name('revoke-token');
            Route::get('{publicationAccessRequest}/custom-document', [\App\Http\Controllers\Admin\PublicationAccessRequestController::class, 'downloadCustomDocument'])
                ->name('custom-document');
        });

        // Admin Recruitment Management
        Route::prefix('recruitment')->name('recruitment.')->group(function () {
            Route::resource('jobs', \App\Http\Controllers\Admin\RecruitmentJobController::class);
            Route::resource('interviews', \App\Http\Controllers\Admin\InterviewController::class);
            Route::get('interviews/{interview}/results', [\App\Http\Controllers\Admin\InterviewController::class, 'results'])
                ->name('interviews.results');
            Route::get('interviews/{interview}/results/{session}', [\App\Http\Controllers\Admin\InterviewController::class, 'showResult'])
                ->name('interviews.results.show');
            Route::patch('interviews/{interview}/results/{session}/score-short', [\App\Http\Controllers\Admin\InterviewController::class, 'scoreShortAnswers'])
                ->name('interviews.results.score-short');
            Route::post('interviews/{interview}/questions', [\App\Http\Controllers\Admin\InterviewController::class, 'storeQuestion'])
                ->name('interviews.questions.store');
            Route::put('interviews/{interview}/questions/{question}', [\App\Http\Controllers\Admin\InterviewController::class, 'updateQuestion'])
                ->name('interviews.questions.update');
            Route::delete('interviews/{interview}/questions/{question}', [\App\Http\Controllers\Admin\InterviewController::class, 'destroyQuestion'])
                ->name('interviews.questions.destroy');
            Route::post('interviews/{interview}/invites', [\App\Http\Controllers\Admin\InterviewController::class, 'sendInvite'])
                ->name('interviews.invites.send');
            Route::patch('interviews/{interview}/invites/{invite}/revoke', [\App\Http\Controllers\Admin\InterviewController::class, 'revokeInvite'])
                ->name('interviews.invites.revoke');

            Route::get('applications', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'index'])
                ->name('applications.index');
            Route::get('applications/{application}', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'show'])
                ->name('applications.show');
            Route::get('applications/{application}/download-cv', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'downloadCv'])
                ->name('applications.download-cv');
            Route::get('applications/{application}/view-cv', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'viewCv'])
                ->name('applications.view-cv');
            Route::patch('applications/{application}/status', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'updateStatus'])
                ->name('applications.status');
            Route::patch('applications/{application}/notes', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'updateNotes'])
                ->name('applications.notes');
            Route::delete('applications/{application}', [\App\Http\Controllers\Admin\RecruitmentApplicationController::class, 'destroy'])
                ->name('applications.destroy');
        });

        Route::prefix('partnership-proposals')->name('partnership-proposals.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'index'])
                ->name('index');
            Route::get('{proposal}', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'show'])
                ->name('show');
            Route::get('{proposal}/download-document', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'downloadDocument'])
                ->name('download-document');
            Route::get('{proposal}/view-document', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'viewDocument'])
                ->name('view-document');
            Route::patch('{proposal}/status', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'updateStatus'])
                ->name('status');
            Route::patch('{proposal}/notes', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'updateNotes'])
                ->name('notes');
            Route::delete('{proposal}', [\App\Http\Controllers\Admin\PartnershipProposalController::class, 'destroy'])
                ->name('destroy');
        });

        // Admin Feedback Management
        // Admin Workshops Management
        Route::resource('workshops', \App\Http\Controllers\Admin\WorkshopController::class);
        Route::post('workshops/{workshop}/toggle-active', [\App\Http\Controllers\Admin\WorkshopController::class, 'toggleActive'])->name('workshops.toggle-active');

        // Workshop Gallery Management
        Route::post('workshops/{workshop}/galleries', [\App\Http\Controllers\Admin\WorkshopGalleryController::class, 'store'])->name('workshops.galleries.store');
        Route::put('workshops/{workshop}/galleries/{gallery}', [\App\Http\Controllers\Admin\WorkshopGalleryController::class, 'update'])->name('workshops.galleries.update');
        Route::delete('workshops/{workshop}/galleries/{gallery}', [\App\Http\Controllers\Admin\WorkshopGalleryController::class, 'destroy'])->name('workshops.galleries.destroy');

        // Workshop Testimonial Management
        Route::post('workshops/{workshop}/testimonials', [\App\Http\Controllers\Admin\WorkshopTestimonialController::class, 'store'])->name('workshops.testimonials.store');
        Route::put('workshops/{workshop}/testimonials/{testimonial}', [\App\Http\Controllers\Admin\WorkshopTestimonialController::class, 'update'])->name('workshops.testimonials.update');
        Route::delete('workshops/{workshop}/testimonials/{testimonial}', [\App\Http\Controllers\Admin\WorkshopTestimonialController::class, 'destroy'])->name('workshops.testimonials.destroy');
        Route::post('workshops/{workshop}/testimonials/{testimonial}/toggle-active', [\App\Http\Controllers\Admin\WorkshopTestimonialController::class, 'toggleActive'])->name('workshops.testimonials.toggle-active');

        // Workshop Beneficiary Management
        Route::post('workshops/{workshop}/beneficiaries', [\App\Http\Controllers\Admin\WorkshopBeneficiaryController::class, 'store'])->name('workshops.beneficiaries.store');
        Route::put('workshops/{workshop}/beneficiaries/{beneficiary}', [\App\Http\Controllers\Admin\WorkshopBeneficiaryController::class, 'update'])->name('workshops.beneficiaries.update');
        Route::delete('workshops/{workshop}/beneficiaries/{beneficiary}', [\App\Http\Controllers\Admin\WorkshopBeneficiaryController::class, 'destroy'])->name('workshops.beneficiaries.destroy');

        // Admin Stories Management
        Route::prefix('impact')->name('impact.')->group(function () {
            Route::resource('stories', \App\Http\Controllers\Admin\StoryController::class);
        });
    });
});

require __DIR__.'/auth.php';
