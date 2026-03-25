<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnershipProposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Activitylog\Models\Activity;

class PartnershipProposalController extends Controller
{
    public function index(Request $request)
    {
        $query = PartnershipProposal::query()->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');

            $query->where(function ($builder) use ($search) {
                $builder->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('organization_name', 'like', "%{$search}%");
            });
        }

        $proposals = $query->paginate(20)->withQueryString();
        $statuses = PartnershipProposal::pipelineStatuses();
        $statusLabels = PartnershipProposal::statusLabels();
        $latestReviewByProposal = [];

        $proposalIds = $proposals->getCollection()->pluck('id')->all();

        if (! empty($proposalIds)) {
            $latestActivities = Activity::query()
                ->with('causer')
                ->where('subject_type', PartnershipProposal::class)
                ->whereIn('subject_id', $proposalIds)
                ->where('description', 'updated')
                ->latest()
                ->get()
                ->unique('subject_id');

            $latestReviewByProposal = $latestActivities->keyBy('subject_id');
        }

        return view('admin.partnership-proposals.index', compact(
            'proposals',
            'statuses',
            'statusLabels',
            'latestReviewByProposal'
        ));
    }

    public function show(PartnershipProposal $proposal)
    {
        $statuses = PartnershipProposal::pipelineStatuses();
        $statusLabels = PartnershipProposal::statusLabels();

        $reviewActivities = Activity::query()
            ->with('causer')
            ->where('subject_type', PartnershipProposal::class)
            ->where('subject_id', $proposal->id)
            ->where('description', 'updated')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.partnership-proposals.show', compact(
            'proposal',
            'statuses',
            'statusLabels',
            'reviewActivities'
        ));
    }

    public function downloadDocument(PartnershipProposal $proposal)
    {
        if (! $proposal->proposal_document_path || ! Storage::disk('public')->exists($proposal->proposal_document_path)) {
            return redirect()
                ->back()
                ->with('error', 'Proposal document not found in storage.');
        }

        $path = Storage::disk('public')->path($proposal->proposal_document_path);
        $fileName = 'proposal_'.$proposal->id.'_'.str_replace(' ', '_', $proposal->proposal_document_original_name ?? 'document');

        return response()->download($path, $fileName);
    }

    public function viewDocument(PartnershipProposal $proposal)
    {
        if (! $proposal->proposal_document_path || ! Storage::disk('public')->exists($proposal->proposal_document_path)) {
            return redirect()
                ->back()
                ->with('error', 'Proposal document not found in storage.');
        }

        if (! str_contains((string) $proposal->proposal_document_mime, 'pdf')) {
            return redirect()
                ->route('admin.partnership-proposals.show', $proposal)
                ->with('error', 'Inline preview is only available for PDF documents.');
        }

        return response()->file(Storage::disk('public')->path($proposal->proposal_document_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.($proposal->proposal_document_original_name ?? 'proposal.pdf').'"',
        ]);
    }

    public function updateStatus(Request $request, PartnershipProposal $proposal)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(PartnershipProposal::pipelineStatuses())],
        ]);

        $proposal->update([
            'status' => $validated['status'],
            'reviewed_at' => $validated['status'] === 'submitted' ? null : now(),
        ]);

        return redirect()
            ->route('admin.partnership-proposals.show', $proposal)
            ->with('success', 'Proposal status updated.');
    }

    public function updateNotes(Request $request, PartnershipProposal $proposal)
    {
        $validated = $request->validate([
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $proposal->update([
            'internal_notes' => $validated['internal_notes'],
            'reviewed_at' => $proposal->reviewed_at ?? now(),
        ]);

        return redirect()
            ->route('admin.partnership-proposals.show', $proposal)
            ->with('success', 'Internal notes saved.');
    }

    public function destroy(PartnershipProposal $proposal)
    {
        $proposal->delete();

        return redirect()
            ->route('admin.partnership-proposals.index')
            ->with('success', 'Proposal deleted successfully.');
    }
}
