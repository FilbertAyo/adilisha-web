<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Mail\PartnershipProposalSubmittedMail;
use App\Models\PartnershipProposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PartnershipController extends Controller
{
    public function index(): View
    {
        return view('landing.partnership.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'alternate_phone' => ['nullable', 'string', 'max:50'],
            'organization_name' => ['required', 'string', 'max:255'],
            'position_title' => ['required', 'string', 'max:255'],
            'organization_type' => ['required', 'string', 'max:100'],
            'organization_website' => ['nullable', 'url', 'max:255'],
            'street_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'region_state' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:100'],
            'partnership_area' => ['required', 'string', 'max:100'],
            'partnership_duration' => ['required', 'string', 'max:50'],
            'estimated_budget_value' => ['nullable', 'string', 'max:255'],
            'target_geographic_area' => ['nullable', 'string', 'max:100'],
            'heard_about_us' => ['required', 'string', 'max:100'],
            'preferred_contact_method' => ['required', 'string', 'max:100'],
            'proposal_message' => ['required', 'string', 'max:10000'],
            'additional_comments' => ['nullable', 'string', 'max:5000'],
            'proposal_document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'agreement' => ['accepted'],
        ]);

        try {
            $documentPath = null;
            $documentOriginalName = null;
            $documentMime = null;
            $documentSize = null;

            if ($request->hasFile('proposal_document')) {
                $file = $request->file('proposal_document');
                $filename = now()->format('YmdHis').'_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                $filename .= '.'.$file->getClientOriginalExtension();

                $documentPath = $file->storeAs('partnership-proposals/documents', $filename, 'public');
                $documentOriginalName = $file->getClientOriginalName();
                $documentMime = $file->getClientMimeType();
                $documentSize = $file->getSize();
            }

            $proposal = PartnershipProposal::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'alternate_phone' => $validated['alternate_phone'] ?? null,
                'organization_name' => $validated['organization_name'],
                'position_title' => $validated['position_title'],
                'organization_type' => $validated['organization_type'],
                'organization_website' => $validated['organization_website'] ?? null,
                'street_address' => $validated['street_address'],
                'city' => $validated['city'],
                'region_state' => $validated['region_state'],
                'postal_code' => $validated['postal_code'] ?? null,
                'country' => $validated['country'],
                'partnership_area' => $validated['partnership_area'],
                'partnership_duration' => $validated['partnership_duration'],
                'estimated_budget_value' => $validated['estimated_budget_value'] ?? null,
                'target_geographic_area' => $validated['target_geographic_area'] ?? null,
                'heard_about_us' => $validated['heard_about_us'],
                'preferred_contact_method' => $validated['preferred_contact_method'],
                'proposal_message' => $validated['proposal_message'],
                'additional_comments' => $validated['additional_comments'] ?? null,
                'proposal_document_path' => $documentPath,
                'proposal_document_original_name' => $documentOriginalName,
                'proposal_document_mime' => $documentMime,
                'proposal_document_size' => $documentSize,
                'consent_given' => true,
                'consent_at' => now(),
                'status' => 'submitted',
            ]);

            try {
                Mail::to(config('mail.from.address'))
                    ->send(new PartnershipProposalSubmittedMail($proposal));
            } catch (\Throwable $mailError) {
                Log::warning('Failed to send partnership proposal email notification.', [
                    'proposal_id' => $proposal->id,
                    'error' => $mailError->getMessage(),
                ]);
            }

            return redirect()
                ->route('partnership')
                ->with('success', 'Thank you! Your partnership proposal was submitted successfully.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('partnership')
                ->with('error', 'Sorry, we could not submit your proposal right now. Please try again.')
                ->withInput();
        }
    }
}
