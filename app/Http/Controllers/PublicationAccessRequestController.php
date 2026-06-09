<?php

namespace App\Http\Controllers;

use App\Mail\PublicationAccessRequestSubmittedMail;
use App\Models\PublicationAccessRequest;
use App\Models\Report;
use App\Services\PublicationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PublicationAccessRequestController extends Controller
{
    public function __construct(
        private PublicationAccessService $accessService
    ) {}

    public function store(Request $request, Report $report)
    {
        if ($report->status !== Report::STATUS_PUBLISHED) {
            return back()->with('error', 'This publication is not available for access requests.');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        if (! $this->accessService->canSubmitRequest($validated['email'], $report)) {
            return back()
                ->withInput()
                ->with('error', 'You have reached the daily limit for access requests. Please try again tomorrow.');
        }

        $accessRequest = PublicationAccessRequest::create([
            'request_number' => 'TEMP',
            'report_id' => $report->id,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'country' => $validated['country'],
            'message' => $validated['message'],
            'status' => PublicationAccessRequest::STATUS_PENDING,
        ]);

        $accessRequest->update([
            'request_number' => sprintf('PAR-%s-%05d', now()->format('Y'), $accessRequest->id),
        ]);

        Mail::to(config('mail.from.address'))
            ->send(new PublicationAccessRequestSubmittedMail($accessRequest));

        return back()->with(
            'success',
            'Your access request has been submitted successfully. Reference: '.$accessRequest->request_number
        );
    }
}
