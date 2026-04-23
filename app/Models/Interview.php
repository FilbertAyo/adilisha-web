<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Interview extends Model
{
    protected $fillable = [
        'recruitment_job_id',
        'title',
        'duration_minutes',
        'is_active',
        'starts_at',
        'ends_at',
        'camera_required',
        'max_attempts',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'camera_required' => 'boolean',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(RecruitmentJob::class, 'recruitment_job_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(InterviewQuestion::class)->orderBy('display_order');
    }

    public function invites(): HasMany
    {
        return $this->hasMany(InterviewInvite::class);
    }
}

