<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => 'User ' . fake()->numberBetween(1, 1000),
            'email' => 'user' . fake()->numberBetween(1, 1000) . '@example.com',
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),

            // Application information
            'name_bn' => 'ব্যবহারকারী ' . fake()->numberBetween(1, 1000),
            'father_name_en' => fake()->name(),
            'father_name_bn' => fake()->name(),
            'father_occupation' => fake()->jobTitle(),
            'father_mobile' => fake()->phoneNumber(),
            'mother_name_en' => fake()->name(),
            'mother_name_bn' => fake()->name(),
            'mother_occupation' => fake()->jobTitle(),
            'mother_mobile' => fake()->phoneNumber(),

            // Personal and cultural information
            'date_of_birth' => fake()->date(),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'religion' => fake()->randomElement(['Islam', 'Hinduism', 'Buddhism', 'Christianity']),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']),
            'educational_institution' => fake()->company(),
            'class_year' => fake()->randomElement(['Class 9', 'Class 10', 'Class 11', 'Class 12', '1st Year', '2nd Year']),
            'roll' => fake()->numberBetween(1, 100),
            'department_subject' => fake()->randomElement(['Quranic Studies', 'Hadith', 'Fiqh', 'Tafsir', 'Islamic History', 'Arabic Language', 'Dawah', 'Community Service']),

            // Contact information
            'mobile_offline' => fake()->phoneNumber(),
            'mobile_online' => fake()->phoneNumber(),
            'facebook_id' => fake()->word() . fake()->numberBetween(1, 999),

            // Address information
            'current_village' => fake()->streetName(),
            'current_house_no' => fake()->buildingNumber(),
            'current_road_no' => fake()->numberBetween(1, 100),
            'current_post_office' => fake()->city(),
            'current_upazila' => fake()->city(),
            'current_district' => fake()->city(),
            'permanent_village' => fake()->streetName(),
            'permanent_road' => fake()->streetName(),
            'permanent_post_office' => fake()->city(),
            'permanent_upazila' => fake()->city(),
            'permanent_district' => fake()->city(),

            // Cultural organization role
            'student_role' => fake()->randomElement(['workshop participant', 'regular member', 'teacher', 'organizer']),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return static
     */
    public function unverified()
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
