<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('status')->default('published')->after('category');
            $table->string('access_type')->default('restricted')->after('status');
            $table->foreignId('publication_category_id')
                ->nullable()
                ->after('access_type')
                ->constrained('publication_categories')
                ->nullOnDelete();
            $table->unsignedInteger('request_count')->default(0)->after('download_count');
        });

        if (Schema::hasTable('publication_categories') && Schema::hasColumn('reports', 'category')) {
            $categories = DB::table('publication_categories')->pluck('id', 'slug');

            foreach (DB::table('reports')->orderBy('id')->get() as $report) {
                $categoryId = $categories[$report->category] ?? null;

                DB::table('reports')->where('id', $report->id)->update([
                    'publication_category_id' => $categoryId,
                    'status' => 'published',
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reports', 'publication_category_id')) {
            try {
                Schema::table('reports', function (Blueprint $table) {
                    $table->dropForeign(['publication_category_id']);
                });
            } catch (\Throwable $e) {
                // Foreign key may not exist; ignore.
            }
        }

        foreach (['status', 'access_type', 'publication_category_id', 'request_count'] as $column) {
            if (Schema::hasColumn('reports', $column)) {
                Schema::table('reports', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
