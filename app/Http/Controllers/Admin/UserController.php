<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Display the specified user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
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

        // Update the user
        $user->update($validatedData);

        return redirect()->route('admin.users.show', $user)->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
