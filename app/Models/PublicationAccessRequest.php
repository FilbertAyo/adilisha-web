<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PublicationAccessRequest extends Model
{
    use LogsActivity;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'request_number',
        'report_id',
        'full_name',
        'email',
        'phone',
        'country',
        'message',
        'custom_document_path',
        'custom_document_original_name',
        'custom_document_size',
        'status',
        'internal_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public static function pipelineStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }

    public static function generateRequestNumber(): string
    {
        $year = now()->format('Y');
        $latestId = static::query()->whereYear('created_at', $year)->max('id') ?? 0;

        return sprintf('PAR-%s-%05d', $year, $latestId + 1);
    }

    public function documentDisk(): string
    {
        return config('publications.document_disk');
    }

    public function documentPath(): ?string
    {
        return $this->custom_document_path ?: $this->report?->file_path;
    }

    public function hasCustomDocument(): bool
    {
        return (bool) $this->custom_document_path;
    }

    public function documentExists(): bool
    {
        $path = $this->documentPath();

        return $path && Storage::disk($this->documentDisk())->exists($path);
    }

    public function documentName(): string
    {
        if ($this->custom_document_path) {
            return $this->custom_document_original_name ?: basename($this->custom_document_path);
        }

        return basename((string) $this->report?->file_path);
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(PublicationAccessToken::class);
    }

    public function activeToken(): HasOne
    {
        return $this->hasOne(PublicationAccessToken::class)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->latest();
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
