<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_invite_id')
                ->constrained('interview_invites')
                ->cascadeOnDelete();
            $table->string('status')->default('not_started'); // not_started|in_progress|submitted|auto_submitted|expired
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('auto_submit_reason')->nullable(); // tab_switch|timer_end|manual_submit
            $table->unsignedInteger('tab_switch_count')->default(0);
            $table->boolean('camera_verified')->default(false);
            $table->timestamp('camera_verified_at')->nullable();
            $table->unsignedInteger('score_mcq')->default(0);
            $table->unsignedInteger('score_total')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['interview_invite_id', 'status']);
            $table->index(['expires_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_sessions');
    }
};

