<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FormField;

class FieldTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $templates = [
            [
                'name' => 'student_name_bn',
                'label' => 'ছাত্রের নাম (বাংলায়)',
                'type' => 'text',
                'required' => true,
                'is_template' => true
            ],
            [
                'name' => 'student_name_en',
                'label' => 'ছাত্রের নাম (ইংরেজিতে)',
                'type' => 'text',
                'required' => true,
                'is_template' => true
            ],
            [
                'name' => 'father_name_bn',
                'label' => 'পিতার নাম (বাংলায়)',
                'type' => 'text',
                'is_template' => true
            ],
            [
                'name' => 'father_name_en',
                'label' => 'পিতার নাম (ইংরেজিতে)',
                'type' => 'text',
                'is_template' => true
            ],
            [
                'name' => 'mother_name_bn',
                'label' => 'মাতার নাম (বাংলায়)',
                'type' => 'text',
                'is_template' => true
            ],
            [
                'name' => 'mother_name_en',
                'label' => 'মাতার নাম (ইংরেজিতে)',
                'type' => 'text',
                'is_template' => true
            ],
            [
                'name' => 'date_of_birth',
                'label' => 'জন্ম তারিখ',
                'type' => 'date',
                'is_template' => true
            ],
            [
                'name' => 'gender',
                'label' => 'লিঙ্গ',
                'type' => 'select',
                'options' => ['ছেলে', 'মেয়ে'],
                'is_template' => true
            ],
            [
                'name' => 'mobile',
                'label' => 'মোবাইল নম্বর',
                'type' => 'text',
                'is_template' => true
            ],
            [
                'name' => 'email',
                'label' => 'ই-মেইল',
                'type' => 'email',
                'is_template' => true
            ]
        ];

        foreach ($templates as $template) {
            FormField::create($template);
        }
    }
}
