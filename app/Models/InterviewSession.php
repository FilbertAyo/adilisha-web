<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewSession extends Model
{
    public const STATUS_NOT_STARTED = 'not_started';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_AUTO_SUBMITTED = 'auto_submitted';
    public const STATUS_EXPIRED = 'expired';

    public const REASON_TAB_SWITCH = 'tab_switch';
    public const REASON_TIMER_END = 'timer_end';
    public const REASON_MANUAL = 'manual_submit';

    protected $fillable = [
        'interview_invite_id',
        'status',
        'started_at',
        'submitted_at',
        'expires_at',
        'auto_submit_reason',
        'tab_switch_count',
        'camera_verified',
        'camera_verified_at',
        'score_mcq',
        'score_total',
        'meta',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'expires_at' => 'datetime',
        'camera_verified' => 'boolean',
        'camera_verified_at' => 'datetime',
        'meta' => 'array',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_NOT_STARTED,
            self::STATUS_IN_PROGRESS,
            self::STATUS_SUBMITTED,
            self::STATUS_AUTO_SUBMITTED,
            self::STATUS_EXPIRED,
        ];
    }

    public function invite(): BelongsTo
    {
        return $this->belongsTo(InterviewInvite::class, 'interview_invite_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(InterviewAnswer::class);
    }
}

