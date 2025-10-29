<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create 10 test users using the factory
        User::factory()->count(10)->create();

        // Create specific test users if they don't already exist
        $testUsers = [
            [
                'name' => 'Test Member 1',
                'email' => 'member1@example.com',
                'password' => Hash::make('password'),
                'name_bn' => 'টেস্ট সদস্য 1',
                'father_name_en' => 'Test Father 1',
                'mother_name_en' => 'Test Mother 1',
                'student_role' => 'regular member',
                'gender' => 'Male',
                'religion' => 'Islam',
                'educational_institution' => 'Test Mosque',
                'class_year' => 'N/A',
            ],
            [
                'name' => 'Test Member 2',
                'email' => 'member2@example.com',
                'password' => Hash::make('password'),
                'name_bn' => 'টেস্ট সদস্য 2',
                'father_name_en' => 'Test Father 2',
                'mother_name_en' => 'Test Mother 2',
                'student_role' => 'workshop participant',
                'gender' => 'Female',
                'religion' => 'Islam',
                'educational_institution' => 'Test Cultural Center',
                'class_year' => 'N/A',
            ],
            [
                'name' => 'Test Teacher',
                'email' => 'teacher@example.com',
                'password' => Hash::make('password'),
                'name_bn' => 'টেস্ট শিক্ষক',
                'father_name_en' => 'Test Father 3',
                'mother_name_en' => 'Test Mother 3',
                'student_role' => 'teacher',
                'gender' => 'Male',
                'religion' => 'Islam',
                'educational_institution' => 'Islamic Cultural Academy',
                'class_year' => 'N/A',
            ]
        ];

        foreach ($testUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
