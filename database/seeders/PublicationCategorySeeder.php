<?php

namespace Database\Seeders;

use App\Models\PublicationCategory;
use Illuminate\Database\Seeder;

class PublicationCategorySeeder extends Seeder
{
    public function run(): void
    {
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
            PublicationCategory::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
