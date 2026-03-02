<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class RecruitmentApplication extends Model
{
    protected $fillable = [
        'recruitment_job_id',
        'name',
        'email',
        'cover_letter',
        'cv_path',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function (self $application) {
            if ($application->cv_path) {
                Storage::disk('public')->delete($application->cv_path);
            }
        });
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(RecruitmentJob::class, 'recruitment_job_id');
    }

    public function getCvUrlAttribute(): string
    {
        return Storage::url($this->cv_path);
    }
}

