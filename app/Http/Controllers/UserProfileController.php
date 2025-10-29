<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserProfileController extends Controller
{
    /**
     * Display the user's profile.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing the user's profile.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate the request data
        $validatedData = $request->validate([
            // Application information
            'application_date' => 'nullable|date',
            'student_photo' => 'nullable|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'father_name_bn' => 'nullable|string|max:255',
            'father_name_en' => 'nullable|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'father_mobile' => 'nullable|string|max:255',
            'mother_name_bn' => 'nullable|string|max:255',
            'mother_name_en' => 'nullable|string|max:255',
            'mother_occupation' => 'nullable|string|max:255',
            'mother_mobile' => 'nullable|string|max:255',

            // Workshop and student information
            'workshop_completion_date' => 'nullable|date',
            'workshop_completion_subject' => 'nullable|string|max:255',
            'workshop_registration_no' => 'nullable|string|max:255',
            'student_id' => 'nullable|string|max:255',
            'interested_subjects' => 'nullable|string',
            'student_subjects' => 'nullable|string',
            'student_department' => 'nullable|string|max:255',
            'user_role' => 'nullable|string|max:255',

            // Address and identification
            'national_id_birth_reg_no' => 'nullable|string|max:255',

            // Current address
            'current_village' => 'nullable|string|max:255',
            'current_house_no' => 'nullable|string|max:255',
            'current_road_no' => 'nullable|string|max:255',
            'current_post_office' => 'nullable|string|max:255',
            'current_upazila' => 'nullable|string|max:255',
            'current_district' => 'nullable|string|max:255',

            // Permanent address
            'permanent_village' => 'nullable|string|max:255',
            'permanent_road' => 'nullable|string|max:255',
            'permanent_post_office' => 'nullable|string|max:255',
            'permanent_upazila' => 'nullable|string|max:255',
            'permanent_district' => 'nullable|string|max:255',

            // Personal and educational information
            'date_of_birth' => 'nullable|date',
            'religion' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:255',
            'educational_institution' => 'nullable|string|max:255',
            'class_year' => 'nullable|string|max:255',
            'roll' => 'nullable|string|max:255',
            'department_subject' => 'nullable|string|max:255',

            // Contact information
            'mobile_offline' => 'nullable|string|max:255',
            'mobile_online' => 'nullable|string|max:255',
            'facebook_id' => 'nullable|string|max:255',
        ]);

        // Update the user's profile
        $user->update($validatedData);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }
}
