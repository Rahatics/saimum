<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Form;
use App\Models\FormField;

class RegistrationFormFieldsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get the first active form or create one
        $form = Form::where('is_active', 1)->first();

        if (!$form) {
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
        }

        // Define the fields we need
        $fields = [
            // Personal Information
            ['name' => 'application_date', 'label' => 'আবেদনের তারিখ', 'type' => 'date', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 1],
            ['name' => 'student_photo', 'label' => 'ছাত্র/ছাত্রীর ছবি', 'type' => 'file', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 2],
            ['name' => 'student_name_bn', 'label' => 'ছাত্র/ছাত্রীর নাম (বাংলা)', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 3],
            ['name' => 'student_name_en', 'label' => 'ছাত্র/ছাত্রীর নাম (ইংরেজি)', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 4],
            ['name' => 'date_of_birth', 'label' => 'জন্ম তারিখ', 'type' => 'date', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 5],
            ['name' => 'religion', 'label' => 'ধর্ম', 'type' => 'select', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 6, 'options' => json_encode(['ইসলাম', 'হিন্দু', 'খ্রিস্টান', 'বৌদ্ধ'])],
            ['name' => 'gender', 'label' => 'লিঙ্গ', 'type' => 'select', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 7, 'options' => json_encode(['পুরুষ', 'মহিলা', 'অন্যান্য'])],
            ['name' => 'nationality', 'label' => 'জাতীয়তা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 8],
            ['name' => 'blood_group', 'label' => 'রক্তের গ্রুপ', 'type' => 'select', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 9, 'options' => json_encode(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            ['name' => 'national_id_birth_reg_no', 'label' => 'জাতীয় পরিচয়পত্র/জন্ম নিবন্ধন নং', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 10],

            // Parent Information
            ['name' => 'father_name_bn', 'label' => 'পিতার নাম (বাংলা)', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 11],
            ['name' => 'father_name_en', 'label' => 'পিতার নাম (ইংরেজি)', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 12],
            ['name' => 'father_occupation', 'label' => 'পিতার পেশা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 13],
            ['name' => 'father_mobile', 'label' => 'পিতার মোবাইল নম্বর', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 14],
            ['name' => 'mother_name_bn', 'label' => 'মাতার নাম (বাংলা)', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 15],
            ['name' => 'mother_name_en', 'label' => 'মাতার নাম (ইংরেজি)', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 16],
            ['name' => 'mother_occupation', 'label' => 'মাতার পেশা', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 17],
            ['name' => 'mother_mobile', 'label' => 'মাতার মোবাইল নম্বর', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 18],

            // Address Information - Current
            ['name' => 'current_address_line1', 'label' => 'বর্তমান ঠিকানা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 19],
            ['name' => 'current_upazila', 'label' => 'উপজেলা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 20],
            ['name' => 'current_district', 'label' => 'জেলা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 21],
            ['name' => 'current_division', 'label' => 'বিভাগ', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 22],

            // Address Information - Permanent
            ['name' => 'permanent_address_line1', 'label' => 'স্থায়ী ঠিকানা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 23],
            ['name' => 'permanent_upazila', 'label' => 'উপজেলা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 24],
            ['name' => 'permanent_district', 'label' => 'জেলা', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 25],
            ['name' => 'permanent_division', 'label' => 'বিভাগ', 'type' => 'text', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 26],

            // Educational Information
            ['name' => 'educational_institution', 'label' => 'প্রতিষ্ঠানের নাম', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 27],
            ['name' => 'class_year', 'label' => 'শ্রেণি/বর্ষ', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 28],
            ['name' => 'roll', 'label' => 'রোল নং', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 29],
            ['name' => 'department_subject', 'label' => 'বিভাগ/বিষয়', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 30],

            // Subjects of Interest (Checkbox field with options)
            ['name' => 'subjects_of_interest', 'label' => 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ', 'type' => 'checkbox', 'required' => true, 'visible' => true, 'editable' => true, 'sort_order' => 31, 'options' => json_encode(['কিরাত', 'গান', 'অভিনয়', 'আবৃত্তি ও উপস্থাপনা'])],

            // Contact Information
            ['name' => 'mobile_offline', 'label' => 'অফলাইন যোগাযোগের মোবাইল নম্বর', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 32],
            ['name' => 'mobile_online', 'label' => 'অনলাইন যোগাযোগের মোবাইল নম্বর', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 33],
            ['name' => 'email', 'label' => 'ইমেইল', 'type' => 'email', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 34],
            ['name' => 'facebook_id', 'label' => 'ফেসবুক আইডি', 'type' => 'text', 'required' => false, 'visible' => true, 'editable' => true, 'sort_order' => 35],
        ];

        // Create or update fields
        foreach ($fields as $fieldData) {
            $existingField = FormField::where('form_id', $form->id)
                ->where('name', $fieldData['name'])
                ->first();

            if ($existingField) {
                $existingField->update($fieldData);
            } else {
                $form->fields()->create($fieldData);
            }
        }

        echo "Registration form fields have been seeded successfully.\n";
    }
}
