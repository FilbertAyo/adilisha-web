<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $categories = [
            ['slug' => 'annual', 'name' => 'Annual Report', 'sort_order' => 1],
            ['slug' => 'program', 'name' => 'Program Report', 'sort_order' => 2],
            ['slug' => 'financial', 'name' => 'Financial Report', 'sort_order' => 3],
            ['slug' => 'impact', 'name' => 'Impact Assessment', 'sort_order' => 4],
            ['slug' => 'strategic', 'name' => 'Strategic Document', 'sort_order' => 5],
            ['slug' => 'public_documents', 'name' => 'Public Documents', 'sort_order' => 6],
            ['slug' => 'donor_reports', 'name' => 'Donor Reports', 'sort_order' => 7],
            ['slug' => 'research', 'name' => 'Research Publications', 'sort_order' => 8],
            ['slug' => 'internal_resources', 'name' => 'Internal Resources', 'sort_order' => 9],
            ['slug' => 'partner_resources', 'name' => 'Partner Resources', 'sort_order' => 10],
        ];

        foreach ($categories as $category) {
            DB::table('publication_categories')->insert(array_merge($category, [
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_categories');
    }
};
