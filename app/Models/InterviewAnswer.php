<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewAnswer extends Model
{
    protected $fillable = [
        'interview_session_id',
        'interview_question_id',
        'selected_option',
        'answer_text',
        'awarded_marks',
        'answered_at',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'awarded_marks' => 'integer',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(InterviewSession::class, 'interview_session_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(InterviewQuestion::class, 'interview_question_id');
    }
}

