<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Form;

class EnsureActiveFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if there's already an active form
        $activeForm = Form::where('is_active', 1)->first();

        if (!$activeForm) {
            // Create a default registration form
            $form = Form::create([
                'name' => 'রেজিস্ট্রেশন ফর্ম',
                'description' => 'আমাদের একাডেমিতে রেজিস্ট্রেশনের জন্য নিচের ফর্মটি পূরণ করুন',
                'is_active' => 1,
                'section_names' => [
                    'personal_info' => 'ব্যক্তিগত তথ্য',
                    'parent_info' => 'অভিভাবকের তথ্য',
                    'address_info' => 'ঠিকানা তথ্য',
                    'educational_info' => 'শিক্ষাগত যোগ্যতা',
                    'subjects_interest' => 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ',
                    'contact_info' => 'যোগাযোগের তথ্য',
                ]
            ]);

            echo "Created default registration form\n";
        } else {
            echo "Active form already exists\n";
        }
    }
}
