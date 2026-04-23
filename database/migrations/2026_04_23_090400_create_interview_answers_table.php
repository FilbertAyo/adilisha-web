<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_session_id')
                ->constrained('interview_sessions')
                ->cascadeOnDelete();
            $table->foreignId('interview_question_id')
                ->constrained('interview_questions')
                ->cascadeOnDelete();
            $table->text('selected_option')->nullable();
            $table->longText('answer_text')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['interview_session_id', 'interview_question_id'], 'ia_session_question_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_answers');
    }
};

