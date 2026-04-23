<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')
                ->constrained('interviews')
                ->cascadeOnDelete();
            $table->unsignedInteger('display_order')->default(1);
            $table->string('type'); // mcq|short
            $table->longText('prompt');
            $table->json('options')->nullable();
            $table->text('correct_option')->nullable();
            $table->text('expected_answer')->nullable();
            $table->unsignedInteger('marks')->default(1);
            $table->timestamps();

            $table->unique(['interview_id', 'display_order']);
            $table->index(['interview_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_questions');
    }
};

