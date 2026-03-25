<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PartnershipProposal extends Model
{
    use LogsActivity;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'alternate_phone',
        'organization_name',
        'position_title',
        'organization_type',
        'organization_website',
        'street_address',
        'city',
        'region_state',
        'postal_code',
        'country',
        'partnership_area',
        'partnership_duration',
        'estimated_budget_value',
        'target_geographic_area',
        'heard_about_us',
        'preferred_contact_method',
        'proposal_message',
        'additional_comments',
        'proposal_document_path',
        'proposal_document_original_name',
        'proposal_document_mime',
        'proposal_document_size',
        'consent_given',
        'consent_at',
        'status',
        'reviewed_at',
        'internal_notes',
    ];

    /**
     * Ordered review statuses for proposals.
     *
     * @return list<string>
     */
    public static function pipelineStatuses(): array
    {
        return [
            'submitted',
            'in_review',
            'follow_up',
            'approved',
            'declined',
        ];
    }

    /**
     * Human-readable status labels.
     *
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            'submitted' => 'Submitted',
            'in_review' => 'In Review',
            'follow_up' => 'Follow Up',
            'approved' => 'Approved',
            'declined' => 'Declined',
        ];
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'submitted' => 'bg-secondary',
            'in_review' => 'bg-primary',
            'follow_up' => 'bg-warning text-dark',
            'approved' => 'bg-success',
            'declined' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function (self $proposal) {
            if ($proposal->proposal_document_path) {
                Storage::disk('public')->delete($proposal->proposal_document_path);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'consent_given' => 'boolean',
            'consent_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function getProposalDocumentUrlAttribute(): ?string
    {
        if (! $this->proposal_document_path) {
            return null;
        }

        return Storage::url($this->proposal_document_path);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('admin')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
