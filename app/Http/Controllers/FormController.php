<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\FormField;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FormController extends Controller
{
    /**
     * Display the specified form.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function show(Form $form = null)
    {
        // If no form is provided or form is not found, use form ID 1 (registration form)
        if (!$form) {
            $form = Form::find(1);

            // If form with ID 1 doesn't exist, redirect to home with error
            if (!$form) {
                return redirect()->route('home')->with('error', 'রেজিস্ট্রেশন ফর্ম পাওয়া যায়নি।');
            }
        }

        // Check if form is active
        if (!$form->is_active) {
            return redirect()->route('home')->with('error', 'এই ফর্মটি বর্তমানে সক্রিয় নয়।');
        }

        // Load form fields
        $form->load('fields');

        return view('forms.dynamic', compact('form'));
    }

    /**
     * Store a new application from the dynamic form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function submit(Request $request, Form $form = null)
    {
        // If no form is provided or form is not found, use form ID 1 (registration form)
        if (!$form) {
            $form = Form::find(1);

            // If form with ID 1 doesn't exist, redirect to home with error
            if (!$form) {
                return redirect()->route('home')->with('error', 'রেজিস্ট্রেশন ফর্ম পাওয়া যায়নি।');
            }
        }

        // Check if form is active
        if (!$form->is_active) {
            return redirect()->route('home')->with('error', 'এই ফর্মটি বর্তমানে সক্রিয় নয়।');
        }

        // Load form fields
        $form->load('fields');

        // Build validation rules
        $rules = [];
        $customMessages = [];

        foreach ($form->fields as $field) {
            if ($field->required && $field->visible) {
                // Special handling for array fields
                if ($field->type === 'checkbox' && $field->name === 'subjects_of_interest') {
                    $rules[$field->name] = 'required|array';
                    $rules[$field->name . '.*'] = 'required';
                    $customMessages[$field->name . '.required'] = $field->label . ' এর জন্য কমপক্ষে একটি বিষয় নির্বাচন করুন।';
                    $customMessages[$field->name . '.*.required'] = $field->label . ' এর জন্য কমপক্ষে একটি বিষয় নির্বাচন করুন।';
                } else {
                    $rules[$field->name] = 'required';
                    $customMessages[$field->name . '.required'] = $field->label . ' প্রয়োজন।';
                }
            }

            // Add type-specific validation rules
            switch ($field->type) {
                case 'email':
                    $rules[$field->name] .= '|email';
                    $customMessages[$field->name . '.email'] = $field->label . ' একটি বৈধ ইমেইল ঠিকানা হতে হবে।';
                    break;
                case 'number':
                    $rules[$field->name] .= '|numeric';
                    break;
                case 'file':
                    $rules[$field->name] .= '|file';
                    break;
                case 'date':
                    $rules[$field->name] .= '|date';
                    break;
            }

            // Clean up the rule string
            if (isset($rules[$field->name]) && substr($rules[$field->name], 0, 1) === '|') {
                $rules[$field->name] = substr($rules[$field->name], 1);
            }

            // Clean up array field rules
            if (isset($rules[$field->name . '.*']) && substr($rules[$field->name . '.*'], 0, 1) === '|') {
                $rules[$field->name . '.*'] = substr($rules[$field->name . '.*'], 1);
            }
        }

        // Validate the request
        $validatedData = $request->validate($rules, $customMessages);

        // Handle file uploads
        $filePaths = [];
        foreach ($form->fields as $field) {
            if ($field->type === 'file' && $request->hasFile($field->name)) {
                $filePaths[$field->name] = $request->file($field->name)->store('form_uploads', 'public');
            }
        }

        // Parse the address lines to extract individual components
        $currentAddressParts = explode(',', $validatedData['current_address_line1'] ?? '');
        $permanentAddressParts = explode(',', $validatedData['permanent_address_line1'] ?? '');

        // Create user data array
        $userData = [
            // Set default role to applicant
            'user_role' => 'applicant',
            // Set default password
            'password' => bcrypt('password'),
            // Automatically set the application date to current date and time
            'application_date' => Carbon::now(),
        ];

        // Map form fields to user fields
        $fieldMappings = [
            'student_photo' => 'student_photo',
            'student_name_bn' => 'name_bn',
            'student_name_en' => 'name',
            'father_name_bn' => 'father_name_bn',
            'father_name_en' => 'father_name_en',
            'father_occupation' => 'father_occupation',
            'father_mobile' => 'father_mobile',
            'mother_name_bn' => 'mother_name_bn',
            'mother_name_en' => 'mother_name_en',
            'mother_occupation' => 'mother_occupation',
            'mother_mobile' => 'mother_mobile',
            'national_id_birth_reg_no' => 'national_id_birth_reg_no',
            'current_address_line1' => 'current_village', // This will need parsing
            'current_upazila' => 'current_upazila',
            'current_district' => 'current_district',
            'current_division' => 'current_division',
            'permanent_address_line1' => 'permanent_village', // This will need parsing
            'permanent_upazila' => 'permanent_upazila',
            'permanent_district' => 'permanent_district',
            'permanent_division' => 'permanent_division',
            'date_of_birth' => 'date_of_birth',
            'religion' => 'religion',
            'gender' => 'gender',
            'nationality' => 'nationality',
            'blood_group' => 'blood_group',
            'educational_institution' => 'educational_institution',
            'class_year' => 'class_year',
            'roll' => 'roll',
            'department_subject' => 'department_subject',
            'mobile_offline' => 'mobile_offline',
            'mobile_online' => 'mobile_online',
            'email' => 'email',
            'facebook_id' => 'facebook_id',
            'payment_date' => 'payment_date',
            'payment_method' => 'payment_method',
            'transaction_id' => 'transaction_id',
            'payment_status' => 'payment_status',
            'due_payment_date' => 'due_payment_date',
            'transcript_certificate_upload' => 'transcript_certificate_upload',
            'previous_event_participation' => 'previous_event_participation',
            'special_skills' => 'special_skills',
            'certificates_of_appreciation' => 'certificates_of_appreciation',
            'comments' => 'comments',
            'permanent_house_no' => 'permanent_house_no',
            'subjects_of_interest' => 'subjects_of_interest',
        ];

        // Map validated data to user fields
        foreach ($fieldMappings as $formField => $userField) {
            if (isset($validatedData[$formField])) {
                // Special handling for array fields
                if ($formField === 'subjects_of_interest' && is_array($validatedData[$formField])) {
                    $userData[$userField] = implode(', ', $validatedData[$formField]);
                } else {
                    $userData[$userField] = $validatedData[$formField];
                }
            }
        }

        // Handle file paths
        foreach ($filePaths as $field => $path) {
            if (isset($fieldMappings[$field])) {
                $userData[$fieldMappings[$field]] = $path;
            }
        }

        // Handle address parsing
        // Current address
        $userData['current_village'] = isset($currentAddressParts[0]) ? trim($currentAddressParts[0]) : null;
        $userData['current_house_no'] = isset($currentAddressParts[1]) ? trim($currentAddressParts[1]) : null;
        $userData['current_road_no'] = isset($currentAddressParts[2]) ? trim($currentAddressParts[2]) : null;
        $userData['current_post_office'] = isset($currentAddressParts[3]) ? trim($currentAddressParts[3]) : null;

        // Permanent address
        $userData['permanent_village'] = isset($permanentAddressParts[0]) ? trim($permanentAddressParts[0]) : null;
        $userData['permanent_house_no'] = isset($permanentAddressParts[1]) ? trim($permanentAddressParts[1]) : null;
        $userData['permanent_road'] = isset($permanentAddressParts[2]) ? trim($permanentAddressParts[2]) : null;
        $userData['permanent_post_office'] = isset($permanentAddressParts[3]) ? trim($permanentAddressParts[3]) : null;

        // Generate registration number if form has prefix settings
        if ($form->registration_prefix && $form->registration_start) {
            $userData['workshop_registration_no'] = $form->generateRegistrationNumber();
        }

        try {
            // Save the application data to the users table
            $user = User::create($userData);

            // Log successful application
            Log::info('New application submitted', ['user_id' => $user->id, 'name' => $user->name]);

            // Redirect with success message
            return redirect()->back()->with('success', 'আপনার আবেদনটি সফলভাবে জমা হয়েছে। আমরা শীঘ্রই আপনার সাথে যোগাযোগ করব।');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Application submission error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);

            // Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'আবেদন জমা দেওয়ার সময় একটি ত্রুটি হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
        }
    }
}
