<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if admin user already exists
        $adminUser = User::where('email', 'admin@example.com')->first();

        if ($adminUser) {
            // Update existing admin user with additional fields
            $adminUser->update([
                'name' => 'Admin User',
                'student_role' => 'admin',
            ]);
        } else {
            // Create new admin user
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'student_role' => 'admin',
            ]);
        }
    }
}
