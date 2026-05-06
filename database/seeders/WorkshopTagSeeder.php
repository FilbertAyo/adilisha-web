<?php

namespace Database\Seeders;

use App\Models\WorkshopTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkshopTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Education',
            'Technology',
            'Leadership',
            'Skills Development',
            'Career Guidance',
            'Mentorship',
            'Youth Empowerment',
            'Life Skills',
            'Entrepreneurship',
            'STEM',
            'Arts & Creativity',
            'Communication',
            'Team Building',
            'Problem Solving',
            'Financial Literacy',
            'Digital Skills',
            'Public Speaking',
            'Innovation',
            'Community Service',
            'Personal Development',
        ];

        foreach ($tags as $tagName) {
            $slug = Str::slug($tagName);

            WorkshopTag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $tagName]
            );
        }
    }
}
