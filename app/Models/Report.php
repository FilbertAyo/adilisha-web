<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Report extends Model
{
    use LogsActivity;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const ACCESS_OPEN = 'open';

    public const ACCESS_RESTRICTED = 'restricted';

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'thumbnail_path',
        'file_size',
        'year',
        'category',
        'highlights',
        'published_date',
        'is_featured',
        'download_count',
        'status',
        'access_type',
        'publication_category_id',
        'request_count',
    ];

    protected $casts = [
        'highlights' => 'array',
        'published_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_PUBLISHED,
        ];
    }

    public static function accessTypes(): array
    {
        return [
            self::ACCESS_OPEN,
            self::ACCESS_RESTRICTED,
        ];
    }

    public function isOpen(): bool
    {
        return $this->access_type === self::ACCESS_OPEN;
    }

    public function isRestricted(): bool
    {
        return $this->access_type !== self::ACCESS_OPEN;
    }

    public function publicationCategory(): BelongsTo
    {
        return $this->belongsTo(PublicationCategory::class);
    }

    public function accessRequests(): HasMany
    {
        return $this->hasMany(PublicationAccessRequest::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path) {
            return asset('storage/'.$this->thumbnail_path);
        }

        return asset('front-end/images/default-report-thumb.jpg');
    }

    public function getCategoryLabelAttribute(): string
    {
        if ($this->publicationCategory) {
            return $this->publicationCategory->name;
        }

        return ucfirst((string) $this->category);
    }

    public function documentExists(): bool
    {
        return $this->file_path
            && Storage::disk(config('publications.document_disk'))->exists($this->file_path);
    }

    public function documentDiskPath(): ?string
    {
        if (! $this->documentExists()) {
            return null;
        }

        return Storage::disk(config('publications.document_disk'))->path($this->file_path);
    }

    public function incrementDownloads(): void
    {
        $this->increment('download_count');
    }

    public function incrementRequestCount(): void
    {
        $this->increment('request_count');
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
