<?php

namespace App\Services;

use App\Mail\PublicationAccessApprovedMail;
use App\Models\PublicationAccessRequest;
use App\Models\PublicationAccessToken;
use App\Models\Report;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class PublicationAccessService
{
    public function approveRequest(
        PublicationAccessRequest $request,
        int $reviewerId,
        ?int $expiryDays = null
    ): PublicationAccessToken {
        return DB::transaction(function () use ($request, $reviewerId, $expiryDays) {
            $request->tokens()
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

            $wasPending = $request->status === PublicationAccessRequest::STATUS_PENDING;

            $request->update([
                'status' => PublicationAccessRequest::STATUS_APPROVED,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
            ]);

            if ($wasPending) {
                $request->report?->incrementRequestCount();
            }

            $plainToken = PublicationAccessToken::generatePlainToken();
            $expiryDays = $expiryDays ?? config('publications.access_link_expiry_days');

            $token = $request->tokens()->create([
                'report_id' => $request->report_id,
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => now()->addDays($expiryDays),
            ]);

            $accessLink = URL::route('publications.access.download', ['token' => $plainToken]);
            Mail::to($request->email)->send(new PublicationAccessApprovedMail($request, $token, $accessLink));

            $token->setAttribute('plain_token', $plainToken);

            return $token;
        });
    }

    public function rejectRequest(PublicationAccessRequest $request, int $reviewerId): void
    {
        $request->tokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        $request->update([
            'status' => PublicationAccessRequest::STATUS_REJECTED,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
        ]);
    }

    public function resendAccessLink(
        PublicationAccessRequest $request,
        ?int $expiryDays = null
    ): PublicationAccessToken {
        if ($request->status !== PublicationAccessRequest::STATUS_APPROVED) {
            throw new \InvalidArgumentException('Only approved requests can receive access links.');
        }

        $request->tokens()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        $plainToken = PublicationAccessToken::generatePlainToken();
        $expiryDays = $expiryDays ?? config('publications.access_link_expiry_days');

        $token = $request->tokens()->create([
            'report_id' => $request->report_id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays($expiryDays),
        ]);

        $accessLink = URL::route('publications.access.download', ['token' => $plainToken]);
        Mail::to($request->email)->send(new PublicationAccessApprovedMail($request, $token, $accessLink));

        return $token;
    }

    public function findValidToken(string $plainToken): ?PublicationAccessToken
    {
        $token = PublicationAccessToken::query()
            ->with(['report', 'accessRequest.report'])
            ->where('token_hash', hash('sha256', $plainToken))
            ->first();

        if (! $token || ! $token->isValid()) {
            return null;
        }

        return $token;
    }

    public function recordDownload(PublicationAccessToken $token): void
    {
        $token->update([
            'last_accessed_at' => now(),
            'download_count' => $token->download_count + 1,
        ]);

        $token->report?->incrementDownloads();
    }

    public function canSubmitRequest(string $email, Report $report): bool
    {
        if ($report->status !== Report::STATUS_PUBLISHED) {
            return false;
        }

        $dailyLimit = config('publications.max_requests_per_email_per_day');
        $todayCount = PublicationAccessRequest::query()
            ->where('email', $email)
            ->whereDate('created_at', today())
            ->count();

        return $todayCount < $dailyLimit;
    }
}
