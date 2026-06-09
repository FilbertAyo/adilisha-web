<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PublicationAccessToken extends Model
{
    protected $fillable = [
        'publication_access_request_id',
        'report_id',
        'token_hash',
        'expires_at',
        'last_accessed_at',
        'download_count',
        'revoked_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_accessed_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public static function generatePlainToken(): string
    {
        return Str::random(64);
    }

    public function accessRequest(): BelongsTo
    {
        return $this->belongsTo(PublicationAccessRequest::class, 'publication_access_request_id');
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function isValid(): bool
    {
        if ($this->revoked_at !== null) {
            return false;
        }

        if ($this->expires_at->isPast()) {
            return false;
        }

        if ($this->accessRequest?->status !== PublicationAccessRequest::STATUS_APPROVED) {
            return false;
        }

        return true;
    }

    public function revoke(): void
    {
        $this->update(['revoked_at' => now()]);
    }
}
