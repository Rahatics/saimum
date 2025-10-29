<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ApplicationController extends Controller
{
    /**
     * Show the application form.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('forms.application');
    }

    /**
     * Store a new application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            // Validate the request
            $validatedData = $request->validate([
                'application_date' => 'required|date',
                'student_photo' => 'nullable|image|max:2048',
                'student_name_bn' => 'required|string|max:255',
                'student_name_en' => 'required|string|max:255',
                'father_name_bn' => 'nullable|string|max:255',
                'father_name_en' => 'nullable|string|max:255',
                'father_occupation' => 'nullable|string|max:255',
                'father_mobile' => 'nullable|string|max:20',
                'mother_name_bn' => 'nullable|string|max:255',
                'mother_name_en' => 'nullable|string|max:255',
                'mother_occupation' => 'nullable|string|max:255',
                'mother_mobile' => 'nullable|string|max:20',
                'national_id_birth_reg_no' => 'nullable|string|max:255',
                'current_address_line1' => 'nullable|string|max:255',
                'current_upazila' => 'nullable|string|max:255',
                'current_district' => 'nullable|string|max:255',
                'current_division' => 'nullable|string|max:255',
                'permanent_address_line1' => 'nullable|string|max:255',
                'permanent_upazila' => 'nullable|string|max:255',
                'permanent_district' => 'nullable|string|max:255',
                'permanent_division' => 'nullable|string|max:255',
                'date_of_birth' => 'nullable|date',
                'religion' => 'nullable|string|max:255',
                'gender' => 'nullable|string|in:ছেলে,মেয়ে',
                'nationality' => 'nullable|string|max:255',
                'blood_group' => 'nullable|string|max:10',
                'educational_institution' => 'nullable|string|max:255',
                'class_year' => 'nullable|string|max:255',
                'roll' => 'nullable|string|max:255',
                'department_subject' => 'nullable|string|max:255',
                'mobile_offline' => 'nullable|string|max:20',
                'mobile_online' => 'nullable|string|max:20',
                'email' => 'nullable|email|max:255',
                'facebook_id' => 'nullable|string|max:255',
                'payment_date' => 'nullable|date',
                'payment_method' => 'nullable|string|max:255',
                'transaction_id' => 'nullable|string|max:255',
                'payment_status' => 'nullable|string|max:255',
                'due_payment_date' => 'nullable|date',
                'transcript_certificate_upload' => 'nullable|file',
                'previous_event_participation' => 'nullable|string',
                'special_skills' => 'nullable|string',
                'certificates_of_appreciation' => 'nullable|string',
                'comments' => 'nullable|string',
                'permanent_house_no' => 'nullable|string|max:255',
            ], [
                'student_name_bn.required' => 'শিক্ষার্থীর নাম (বাংলায়) প্রয়োজন।',
                'student_name_en.required' => 'শিক্ষার্থীর নাম (ইংরেজিতে) প্রয়োজন।',
                'student_photo.image' => 'ছবি অবশ্যই একটি চিত্র ফাইল হতে হবে।',
                'student_photo.max' => 'ছবির সাইজ 2MB এর বেশি হতে পারবে না।',
                'email.email' => 'ই-মেইল ঠিকানা সঠিক হতে হবে।',
            ]);

            // Handle file uploads
            $photoPath = null;
            if ($request->hasFile('student_photo')) {
                $photoPath = $request->file('student_photo')->store('photos', 'public');
            }

            $transcriptPath = null;
            if ($request->hasFile('transcript_certificate_upload')) {
                $transcriptPath = $request->file('transcript_certificate_upload')->store('transcripts', 'public');
            }

            // Parse the address lines to extract individual components
            $currentAddressParts = explode(',', $validatedData['current_address_line1'] ?? '');
            $permanentAddressParts = explode(',', $validatedData['permanent_address_line1'] ?? '');

            // Initialize user data array
            $userData = [
                // Application information
                'application_date' => $validatedData['application_date'],
                'student_photo' => $photoPath,
                'name_bn' => $validatedData['student_name_bn'],
                'name' => $validatedData['student_name_en'],

                // Father information
                'father_name_bn' => $validatedData['father_name_bn'] ?? null,
                'father_name_en' => $validatedData['father_name_en'] ?? null,
                'father_occupation' => $validatedData['father_occupation'] ?? null,
                'father_mobile' => $validatedData['father_mobile'] ?? null,

                // Mother information
                'mother_name_bn' => $validatedData['mother_name_bn'] ?? null,
                'mother_name_en' => $validatedData['mother_name_en'] ?? null,
                'mother_occupation' => $validatedData['mother_occupation'] ?? null,
                'mother_mobile' => $validatedData['mother_mobile'] ?? null,

                // Address and identification
                'national_id_birth_reg_no' => $validatedData['national_id_birth_reg_no'] ?? null,

                // Current address
                'current_village' => isset($currentAddressParts[0]) ? trim($currentAddressParts[0]) : null,
                'current_house_no' => isset($currentAddressParts[1]) ? trim($currentAddressParts[1]) : null,
                'current_road_no' => isset($currentAddressParts[2]) ? trim($currentAddressParts[2]) : null,
                'current_post_office' => isset($currentAddressParts[3]) ? trim($currentAddressParts[3]) : null,
                'current_upazila' => $validatedData['current_upazila'] ?? null,
                'current_district' => $validatedData['current_district'] ?? null,
                'current_division' => $validatedData['current_division'] ?? null,

                // Permanent address
                'permanent_village' => isset($permanentAddressParts[0]) ? trim($permanentAddressParts[0]) : null,
                'permanent_house_no' => isset($permanentAddressParts[1]) ? trim($permanentAddressParts[1]) : null,
                'permanent_road' => isset($permanentAddressParts[2]) ? trim($permanentAddressParts[2]) : null,
                'permanent_post_office' => isset($permanentAddressParts[3]) ? trim($permanentAddressParts[3]) : null,
                'permanent_upazila' => $validatedData['permanent_upazila'] ?? null,
                'permanent_district' => $validatedData['permanent_district'] ?? null,
                'permanent_division' => $validatedData['permanent_division'] ?? null,

                // Personal and educational information
                'date_of_birth' => $validatedData['date_of_birth'] ?? null,
                'religion' => $validatedData['religion'] ?? null,
                'gender' => $validatedData['gender'] ?? null,
                'nationality' => $validatedData['nationality'] ?? null,
                'blood_group' => $validatedData['blood_group'] ?? null,
                'educational_institution' => $validatedData['educational_institution'] ?? null,
                'class_year' => $validatedData['class_year'] ?? null,
                'roll' => $validatedData['roll'] ?? null,
                'department_subject' => $validatedData['department_subject'] ?? null,

                // Contact information
                'mobile_offline' => $validatedData['mobile_offline'] ?? null,
                'mobile_online' => $validatedData['mobile_online'] ?? null,
                'email' => $validatedData['email'] ?? null,
                'facebook_id' => $validatedData['facebook_id'] ?? null,

                // Financial information
                'payment_date' => $validatedData['payment_date'] ?? null,
                'payment_method' => $validatedData['payment_method'] ?? null,
                'transaction_id' => $validatedData['transaction_id'] ?? null,
                'payment_status' => $validatedData['payment_status'] ?? null,
                'due_payment_date' => $validatedData['due_payment_date'] ?? null,

                // Additional information
                'transcript_certificate_upload' => $transcriptPath,
                'previous_event_participation' => $validatedData['previous_event_participation'] ?? null,
                'special_skills' => $validatedData['special_skills'] ?? null,
                'certificates_of_appreciation' => $validatedData['certificates_of_appreciation'] ?? null,
                'comments' => $validatedData['comments'] ?? null,
                'permanent_house_no' => $validatedData['permanent_house_no'] ?? null,

                // Set default password
                'password' => bcrypt('password'), // Default password, should be changed by user
            ];

            // Handle user role - always set to applicant for new applications
            $userData['user_role'] = 'applicant';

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
