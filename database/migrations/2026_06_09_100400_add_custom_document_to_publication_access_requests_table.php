<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publication_access_requests', function (Blueprint $table) {
            $table->string('custom_document_path')->nullable()->after('message');
            $table->string('custom_document_original_name')->nullable()->after('custom_document_path');
            $table->string('custom_document_size')->nullable()->after('custom_document_original_name');
        });
    }

    public function down(): void
    {
        Schema::table('publication_access_requests', function (Blueprint $table) {
            $table->dropColumn([
                'custom_document_path',
                'custom_document_original_name',
                'custom_document_size',
            ]);
        });
    }
};
