<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Form;
use App\Models\FormField;

class RegistrationFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create the default registration form
        $form = Form::create([
            'name' => 'ছাত্র আবেদনপত্র',
            'description' => 'সাইমুম শিল্পীগোষ্ঠীতে ভর্তির জন্য আবেদনপত্঍র',
            'is_active' => true,
            'registration_prefix' => 'REG',
            'registration_start' => 1000,
            'registration_end' => 9999,
            'form_fee' => 0.00,
        ]);

        // Create form fields based on user data
        $fields = [
            // Application date (auto-filled)
            [
                'form_id' => $form->id,
                'name' => 'application_date',
                'label' => 'আবেদনের তারিখ',
                'type' => 'date',
                'required' => true,
                'visible' => true,
                'editable' => false,
                'sort_order' => 1,
            ],
            // Student photo
            [
                'form_id' => $form->id,
                'name' => 'student_photo',
                'label' => 'ছাত্রের ছবি',
                'type' => 'file',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 2,
            ],
            // Student name (Bangla)
            [
                'form_id' => $form->id,
                'name' => 'student_name_bn',
                'label' => 'ছাত্রের নাম (বাংলায়)',
                'type' => 'text',
                'required' => true,
                'visible' => true,
                'editable' => true,
                'sort_order' => 3,
            ],
            // Student name (English)
            [
                'form_id' => $form->id,
                'name' => 'student_name_en',
                'label' => 'ছাত্রের নাম (ইংরেজিতে)',
                'type' => 'text',
                'required' => true,
                'visible' => true,
                'editable' => true,
                'sort_order' => 4,
            ],
            // Father's name (Bangla)
            [
                'form_id' => $form->id,
                'name' => 'father_name_bn',
                'label' => 'পিতার নাম (বাংলায়)',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 5,
            ],
            // Father's name (English)
            [
                'form_id' => $form->id,
                'name' => 'father_name_en',
                'label' => 'পিতার নাম (ইংরেজিতে)',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 6,
            ],
            // Father's occupation
            [
                'form_id' => $form->id,
                'name' => 'father_occupation',
                'label' => 'পিতার পেশা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 7,
            ],
            // Father's mobile
            [
                'form_id' => $form->id,
                'name' => 'father_mobile',
                'label' => 'পিতার মোবাইল নম্বর',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 8,
            ],
            // Mother's name (Bangla)
            [
                'form_id' => $form->id,
                'name' => 'mother_name_bn',
                'label' => 'মাতার নাম (বাংলায়)',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 9,
            ],
            // Mother's name (English)
            [
                'form_id' => $form->id,
                'name' => 'mother_name_en',
                'label' => 'মাতার নাম (ইংরেজিতে)',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 10,
            ],
            // Mother's occupation
            [
                'form_id' => $form->id,
                'name' => 'mother_occupation',
                'label' => 'মাতার পেশা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 11,
            ],
            // Mother's mobile
            [
                'form_id' => $form->id,
                'name' => 'mother_mobile',
                'label' => 'মাতার মোবাইল নম্বর',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 12,
            ],
            // National ID/Birth Registration
            [
                'form_id' => $form->id,
                'name' => 'national_id_birth_reg_no',
                'label' => 'জাতীয় পরিচয়পত্র/জন্ম নিবন্ধন নং',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 13,
            ],
            // Current address line 1
            [
                'form_id' => $form->id,
                'name' => 'current_address_line1',
                'label' => 'বর্তমান ঠিকানা (গ্রাম/মহল্লা, হাউস নং, রোড নং, পোস্ট অফিস)',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 14,
            ],
            // Current upazila
            [
                'form_id' => $form->id,
                'name' => 'current_upazila',
                'label' => 'বর্তমান উপজেলা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 15,
            ],
            // Current district
            [
                'form_id' => $form->id,
                'name' => 'current_district',
                'label' => 'বর্তমান জেলা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 16,
            ],
            // Current division
            [
                'form_id' => $form->id,
                'name' => 'current_division',
                'label' => 'বর্তমান বিভাগ',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 17,
            ],
            // Permanent address line 1
            [
                'form_id' => $form->id,
                'name' => 'permanent_address_line1',
                'label' => 'স্থায়ী ঠিকানা (গ্রাম/মহল্লা, হাউস নং, রোড নং, পোস্ট অফিস)',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 18,
            ],
            // Permanent upazila
            [
                'form_id' => $form->id,
                'name' => 'permanent_upazila',
                'label' => 'স্থায়ী উপজেলা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 19,
            ],
            // Permanent district
            [
                'form_id' => $form->id,
                'name' => 'permanent_district',
                'label' => 'স্থায়ী জেলা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 20,
            ],
            // Permanent division
            [
                'form_id' => $form->id,
                'name' => 'permanent_division',
                'label' => 'স্থায়ী বিভাগ',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 21,
            ],
            // Date of birth
            [
                'form_id' => $form->id,
                'name' => 'date_of_birth',
                'label' => 'জন্ম তারিখ',
                'type' => 'date',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 22,
            ],
            // Religion
            [
                'form_id' => $form->id,
                'name' => 'religion',
                'label' => 'ধর্ম',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 23,
            ],
            // Gender
            [
                'form_id' => $form->id,
                'name' => 'gender',
                'label' => 'লিঙ্গ',
                'type' => 'select',
                'options' => json_encode(['ছেলে', 'মেয়ে']),
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 24,
            ],
            // Nationality
            [
                'form_id' => $form->id,
                'name' => 'nationality',
                'label' => 'জাতীয়তা',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 25,
            ],
            // Blood group
            [
                'form_id' => $form->id,
                'name' => 'blood_group',
                'label' => 'রক্তের গ্রুপ',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 26,
            ],
            // Educational institution
            [
                'form_id' => $form->id,
                'name' => 'educational_institution',
                'label' => 'শিক্ষা প্রতিষ্ঠানের নাম',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 27,
            ],
            // Class/Year
            [
                'form_id' => $form->id,
                'name' => 'class_year',
                'label' => 'শ্রেণি/বর্ষ',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 28,
            ],
            // Roll number
            [
                'form_id' => $form->id,
                'name' => 'roll',
                'label' => 'রোল নং',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 29,
            ],
            // Department/Subject
            [
                'form_id' => $form->id,
                'name' => 'department_subject',
                'label' => 'বিভাগ/বিষয়',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 30,
            ],
            // Offline mobile
            [
                'form_id' => $form->id,
                'name' => 'mobile_offline',
                'label' => 'অফলাইন মোবাইল নম্বর',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 31,
            ],
            // Online mobile
            [
                'form_id' => $form->id,
                'name' => 'mobile_online',
                'label' => 'অনলাইন মোবাইল নম্বর',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 32,
            ],
            // Email
            [
                'form_id' => $form->id,
                'name' => 'email',
                'label' => 'ই-মেইল',
                'type' => 'email',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 33,
            ],
            // Facebook ID
            [
                'form_id' => $form->id,
                'name' => 'facebook_id',
                'label' => 'ফেসবুক আইডি',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 34,
            ],
            // Payment date
            [
                'form_id' => $form->id,
                'name' => 'payment_date',
                'label' => 'পেমেন্টের তারিখ',
                'type' => 'date',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 35,
            ],
            // Payment method
            [
                'form_id' => $form->id,
                'name' => 'payment_method',
                'label' => 'পেমেন্ট মাধ্যম',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 36,
            ],
            // Transaction ID
            [
                'form_id' => $form->id,
                'name' => 'transaction_id',
                'label' => 'লেনদেন আইডি',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 37,
            ],
            // Payment status
            [
                'form_id' => $form->id,
                'name' => 'payment_status',
                'label' => 'পেমেন্ট স্ট্যাটাস',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 38,
            ],
            // Due payment date
            [
                'form_id' => $form->id,
                'name' => 'due_payment_date',
                'label' => 'ডিউ পরিশোধের তারিখ',
                'type' => 'date',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 39,
            ],
            // Transcript/Certificate upload
            [
                'form_id' => $form->id,
                'name' => 'transcript_certificate_upload',
                'label' => 'ট্রান্সক্রিপ্ট/সার্টিফিকেট আপলোড',
                'type' => 'file',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 40,
            ],
            // Previous event participation
            [
                'form_id' => $form->id,
                'name' => 'previous_event_participation',
                'label' => 'পূর্বের কর্মসূচির অংশগ্রহণ',
                'type' => 'textarea',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 41,
            ],
            // Special skills
            [
                'form_id' => $form->id,
                'name' => 'special_skills',
                'label' => 'বিশেষ দক্ষতা',
                'type' => 'textarea',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 42,
            ],
            // Certificates of appreciation
            [
                'form_id' => $form->id,
                'name' => 'certificates_of_appreciation',
                'label' => 'প্রশংসাপত্র',
                'type' => 'textarea',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 43,
            ],
            // Comments
            [
                'form_id' => $form->id,
                'name' => 'comments',
                'label' => 'মন্তব্য',
                'type' => 'textarea',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 44,
            ],
            // Permanent house number
            [
                'form_id' => $form->id,
                'name' => 'permanent_house_no',
                'label' => 'স্থায়ী ঠিকানা - বাড়ি নং',
                'type' => 'text',
                'required' => false,
                'visible' => true,
                'editable' => true,
                'sort_order' => 45,
            ],
        ];

        // Create all form fields
        foreach ($fields as $fieldData) {
            FormField::create($fieldData);
        }
    }
}
