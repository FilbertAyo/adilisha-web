<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewQuestion extends Model
{
    public const TYPE_MCQ = 'mcq';

    public const TYPE_SHORT = 'short';

    /** Essay / long-form text (manually graded like short). */
    public const TYPE_LONG = 'long';

    /**
     * @return list<string>
     */
    public static function questionTypes(): array
    {
        return [self::TYPE_MCQ, self::TYPE_SHORT, self::TYPE_LONG];
    }

    /**
     * Types where admin awards marks manually.
     *
     * @return list<string>
     */
    public static function manuallyGradedTypes(): array
    {
        return [self::TYPE_SHORT, self::TYPE_LONG];
    }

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

