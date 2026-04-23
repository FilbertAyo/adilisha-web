<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recruitment_job_id')
                ->nullable()
                ->constrained('recruitment_jobs')
                ->nullOnDelete();
            $table->string('title');
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->boolean('is_active')->default(false);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('camera_required')->default(true);
            $table->unsignedTinyInteger('max_attempts')->default(1);
            $table->timestamps();

            $table->index(['is_active', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};

