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
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->timestamp('hired_at')->nullable()->after('status');
            $table->text('internal_notes')->nullable()->after('hired_at');
        });

        Schema::table('recruitment_jobs', function (Blueprint $table) {
            $table->timestamp('position_filled_at')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->dropColumn(['hired_at', 'internal_notes']);
        });

        Schema::table('recruitment_jobs', function (Blueprint $table) {
            $table->dropColumn('position_filled_at');
        });
    }
};
