<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('feedback');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('from')->nullable();
            $table->string('position')->nullable();
            $table->integer('rating')->default(5);
            $table->text('message');
            $table->boolean('active')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }
};

