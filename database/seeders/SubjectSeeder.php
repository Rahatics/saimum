<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create only the specific subjects requested for the Islamic cultural organization
        $subjects = [
            [
                'name' => 'কিরাত',
                'slug' => 'kirat',
                'description' => 'Quranic recitation with proper pronunciation and rules',
                'category' => 'Religious Studies',
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'name' => 'গান',
                'slug' => 'music',
                'description' => 'Islamic devotional songs and cultural music',
                'category' => 'Arts & Culture',
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'name' => 'অভিনয়',
                'slug' => 'acting',
                'description' => 'Theatrical performance and dramatic arts',
                'category' => 'Arts & Culture',
                'status' => 'active',
                'sort_order' => 3,
            ],
            [
                'name' => 'আবৃত্তি ও উপস্থাপনা',
                'slug' => 'recitation-presentation',
                'description' => 'Poetry recitation and public presentation skills',
                'category' => 'Communication Skills',
                'status' => 'active',
                'sort_order' => 4,
            ],
        ];

        foreach ($subjects as $subjectData) {
            Subject::firstOrCreate(
                ['slug' => $subjectData['slug']],
                $subjectData
            );
        }
    }
}
