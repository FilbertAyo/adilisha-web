<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewQuestion extends Model
{
    public const TYPE_MCQ = 'mcq';

    public const TYPE_SHORT = 'short';

    protected $fillable = [
        'interview_id',
        'display_order',
        'type',
        'prompt',
        'options',
        'correct_option',
        'expected_answer',
        'marks',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(InterviewAnswer::class);
    }
}

