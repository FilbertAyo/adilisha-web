<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')
                ->constrained('interviews')
                ->cascadeOnDelete();
            $table->foreignId('recruitment_application_id')
                ->nullable()
                ->constrained('recruitment_applications')
                ->nullOnDelete();
            $table->string('candidate_name');
            $table->string('candidate_email');
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->string('status')->default('pending'); // pending|accessed|started|submitted|expired|revoked
            $table->timestamps();

            $table->index(['interview_id', 'candidate_email']);
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_invites');
    }
};

