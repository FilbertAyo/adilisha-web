<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RecruitmentApplication extends Model
{
    use LogsActivity;

    protected $fillable = [
        'recruitment_job_id',
        'name',
        'email',
        'cover_letter',
        'cv_path',
        'status',
        'hired_at',
        'internal_notes',
    ];

    /**
     * Ordered pipeline for recruitment (admin + validation).
     *
     * @return list<string>
     */
    public static function pipelineStatuses(): array
    {
        return [
            'submitted',
            'reviewed',
            'shortlisted',
            'interview',
            'hired',
            'rejected',
        ];
    }

    /**
     * Human labels for select lists and display.
     *
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            'submitted' => 'Submitted',
            'reviewed' => 'Reviewed',
            'shortlisted' => 'Shortlisted',
            'interview' => 'Interview',
            'hired' => 'Hired',
            'rejected' => 'Rejected',
        ];
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'submitted' => 'bg-secondary',
            'reviewed' => 'bg-primary',
            'shortlisted' => 'bg-info',
            'interview' => 'bg-warning text-dark',
            'hired' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function (self $application) {
            if ($application->cv_path) {
                Storage::disk('public')->delete($application->cv_path);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'hired_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(RecruitmentJob::class, 'recruitment_job_id');
    }

    public function interviewInvites(): HasMany
    {
        return $this->hasMany(InterviewInvite::class, 'recruitment_application_id');
    }

    public function getCvUrlAttribute(): string
    {
        return Storage::url($this->cv_path);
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
