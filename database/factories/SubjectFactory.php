<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        // Only use the specific subjects requested
        $subjects = [
            [
                'name' => 'কিরাত',
                'description' => 'Quranic recitation with proper pronunciation and rules',
                'category' => 'Religious Studies'
            ],
            [
                'name' => 'গান',
                'description' => 'Islamic devotional songs and cultural music',
                'category' => 'Arts & Culture'
            ],
            [
                'name' => 'অভিনয়',
                'description' => 'Theatrical performance and dramatic arts',
                'category' => 'Arts & Culture'
            ],
            [
                'name' => 'আবৃত্তি ও উপস্থাপনা',
                'description' => 'Poetry recitation and public presentation skills',
                'category' => 'Communication Skills'
            ]
        ];

        $subject = $this->faker->randomElement($subjects);

        return [
            'name' => $subject['name'],
            'slug' => Str::slug($subject['name']),
            'description' => $subject['description'],
            'category' => $subject['category'],
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'sort_order' => $this->faker->numberBetween(1, 4),
        ];
    }
}
