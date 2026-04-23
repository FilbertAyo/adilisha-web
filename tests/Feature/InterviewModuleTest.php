<?php

use App\Models\Interview;
use App\Models\InterviewInvite;
use App\Models\InterviewQuestion;
use App\Models\InterviewSession;
use App\Models\RecruitmentApplication;
use App\Models\RecruitmentJob;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\withSession;

uses(RefreshDatabase::class);

function makeInterviewInvite(array $overrides = []): InterviewInvite
{
    $job = RecruitmentJob::create([
        'title' => 'Developer',
        'slug' => 'developer',
        'is_active' => true,
    ]);

    $application = RecruitmentApplication::create([
        'recruitment_job_id' => $job->id,
        'name' => 'Candidate User',
        'email' => 'candidate@example.com',
        'cover_letter' => 'Cover letter sample',
        'cv_path' => 'cv/sample.pdf',
        'status' => 'shortlisted',
    ]);

    $interview = Interview::create([
        'recruitment_job_id' => $job->id,
        'title' => 'Backend Interview',
        'duration_minutes' => 30,
        'is_active' => true,
        'camera_required' => true,
        'max_attempts' => 1,
    ]);

    return InterviewInvite::create(array_merge([
        'interview_id' => $interview->id,
        'recruitment_application_id' => $application->id,
        'candidate_name' => 'Candidate User',
        'candidate_email' => 'candidate@example.com',
        'token_hash' => hash('sha256', 'plain-token'),
        'expires_at' => now()->addHour(),
        'status' => InterviewInvite::STATUS_PENDING,
    ], $overrides));
}

it('accepts valid magic link and starts interview session', function () {
    $invite = makeInterviewInvite();

    $response = get(route('interviews.magic', ['token' => 'plain-token']));

    $session = InterviewSession::first();
    expect($session)->not->toBeNull();
    expect($invite->fresh()->status)->toBe(InterviewInvite::STATUS_ACCESSED);
    $response->assertRedirect(route('interviews.take', $session));
});

it('rejects expired magic link', function () {
    makeInterviewInvite([
        'token_hash' => hash('sha256', 'expired-token'),
        'expires_at' => now()->subMinute(),
    ]);

    get(route('interviews.magic', ['token' => 'expired-token']))
        ->assertForbidden();
});

it('auto submits interview on tab switch mode', function () {
    $invite = makeInterviewInvite();
    $session = InterviewSession::create([
        'interview_invite_id' => $invite->id,
        'status' => InterviewSession::STATUS_IN_PROGRESS,
        'started_at' => now()->subMinutes(2),
        'expires_at' => now()->addMinutes(20),
    ]);

    withSession(['interview_session_id' => $session->id])
        ->post(route('interviews.submit', $session), ['mode' => 'tab_switch'])
        ->assertOk();

    $updated = $session->fresh();
    expect($updated->status)->toBe(InterviewSession::STATUS_AUTO_SUBMITTED);
    expect($updated->auto_submit_reason)->toBe(InterviewSession::REASON_TAB_SWITCH);
    expect($updated->tab_switch_count)->toBe(1);
});

it('scores mcq responses when submitting manually', function () {
    $invite = makeInterviewInvite();
    $question = InterviewQuestion::create([
        'interview_id' => $invite->interview_id,
        'display_order' => 1,
        'type' => InterviewQuestion::TYPE_MCQ,
        'prompt' => 'What is 2 + 2?',
        'options' => ['2', '3', '4'],
        'correct_option' => '4',
        'marks' => 5,
    ]);

    $session = InterviewSession::create([
        'interview_invite_id' => $invite->id,
        'status' => InterviewSession::STATUS_IN_PROGRESS,
        'started_at' => now()->subMinutes(2),
        'expires_at' => now()->addMinutes(20),
        'camera_verified' => true,
    ]);

    withSession(['interview_session_id' => $session->id])
        ->post(route('interviews.answer.save', [$session, $question]), ['selected_option' => '4'])
        ->assertOk();

    withSession(['interview_session_id' => $session->id])
        ->post(route('interviews.submit', $session), ['mode' => 'manual'])
        ->assertOk();

    expect($session->fresh()->score_total)->toBe(5);
    expect($session->fresh()->status)->toBe(InterviewSession::STATUS_SUBMITTED);
});

