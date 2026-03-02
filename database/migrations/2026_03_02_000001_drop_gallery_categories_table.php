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
        // First remove the foreign key + column from `galleries` if they still exist
        if (Schema::hasTable('galleries') && Schema::hasColumn('galleries', 'category_id')) {
            Schema::table('galleries', function (Blueprint $table) {
                try {
                    $table->dropForeign(['category_id']);
                } catch (\Throwable $e) {
                    // If the foreign key name is different or already dropped, ignore
                }

                $table->dropColumn('category_id');
            });
        }

        // Now it's safe to drop the categories table
        Schema::dropIfExists('gallery_categories');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }
};

