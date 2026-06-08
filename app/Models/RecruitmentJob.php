<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RecruitmentJob extends Model
{
    use LogsActivity;

    protected $fillable = [
        'title',
        'slug',
        'location',
        'employment_type',
        'description',
        'deadline',
        'is_active',
        'position_filled_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_active' => 'boolean',
        'position_filled_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function (self $job) {
            $job->applications()->get()->each->delete();
        });

        static::creating(function (self $job) {
            if (empty($job->slug)) {
                $job->slug = Str::slug($job->title);
            }
        });

        static::updating(function (self $job) {
            if ($job->isDirty('title') && empty($job->slug)) {
                $job->slug = Str::slug($job->title);
            }
        });
    }

    public function applications(): HasMany
    {
        return $this->hasMany(RecruitmentApplication::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Jobs still open for applications on the public recruitment portal.
     */
    public function scopeAcceptingApplications($query)
    {
        return $query
            ->whereNull('position_filled_at')
            ->where(function ($q) {
                $q->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', now());
            });
    }

    public function isDeadlinePassed(): bool
    {
        return $this->deadline !== null && $this->deadline->lt(today());
    }

    public function isAcceptingApplications(): bool
    {
        return $this->is_active
            && $this->position_filled_at === null
            && ! $this->isDeadlinePassed();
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
