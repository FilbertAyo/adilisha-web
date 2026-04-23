<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class InterviewInvite extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCESSED = 'accessed';
    public const STATUS_STARTED = 'started';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_REVOKED = 'revoked';

    protected $fillable = [
        'interview_id',
        'recruitment_application_id',
        'candidate_name',
        'candidate_email',
        'token_hash',
        'expires_at',
        'consumed_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'consumed_at' => 'datetime',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_ACCESSED,
            self::STATUS_STARTED,
            self::STATUS_SUBMITTED,
            self::STATUS_EXPIRED,
            self::STATUS_REVOKED,
        ];
    }

    public static function generatePlainToken(): string
    {
        return Str::random(64);
    }

    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(RecruitmentApplication::class, 'recruitment_application_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(InterviewSession::class);
    }
}

