<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Form;

class UpdateFormSectionNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Update all existing forms with default section names
        Form::all()->each(function ($form) {
            if (is_null($form->section_names)) {
                $form->section_names = [
                    'personal_info' => 'ব্যক্তিগত তথ্য',
                    'parent_info' => 'অভিভাবকের তথ্য',
                    'address_info' => 'ঠিকানা তথ্য',
                    'educational_info' => 'শিক্ষাগত যোগ্যতা',
                    'subjects_interest' => 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ',
                    'contact_info' => 'যোগাযোগের তথ্য',
                ];
                $form->save();
            }
        });
    }
}
