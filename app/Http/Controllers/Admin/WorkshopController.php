<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    /**
     * Display a listing of workshop students.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $workshopStudents = User::where('user_role', 'workshop student')->get();
        return view('admin.workshop.index', compact('workshopStudents'));
    }

    /**
     * Show the form for creating a new workshop student.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // This would typically be used to convert applicants to workshop students
        $applicants = User::where('user_role', 'applicant')->get();
        return view('admin.workshop.create', compact('applicants'));
    }

    /**
     * Store a newly created workshop student in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'workshop_completion_date' => 'required|date',
            'workshop_completion_subject' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($validatedData['user_id']);

        // Update user to workshop student
        $user->update([
            'user_role' => 'workshop participant',
            'workshop_completion_date' => $validatedData['workshop_completion_date'],
            'workshop_completion_subject' => $validatedData['workshop_completion_subject'],
            // Generate workshop registration number
            'workshop_registration_no' => 'WS-' . date('Y') . '-' . rand(1000, 9999),
        ]);

        return redirect()->route('admin.workshop.index')->with('success', 'Workshop student created successfully.');
    }

    /**
     * Display the specified workshop student.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $workshopStudent = User::where('user_role', 'workshop participant')->findOrFail($id);
        return view('admin.workshop.show', compact('workshopStudent'));
    }

    /**
     * Show the form for editing the specified workshop student.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $workshopStudent = User::where('user_role', 'workshop participant')->findOrFail($id);
        return view('admin.workshop.edit', compact('workshopStudent'));
    }

    /**
     * Update the specified workshop student in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'workshop_completion_date' => 'required|date',
            'workshop_completion_subject' => 'required|string|max:255',
        ]);

        $workshopStudent = User::where('user_role', 'workshop participant')->findOrFail($id);

        $workshopStudent->update($validatedData);

        return redirect()->route('admin.workshop.index')->with('success', 'Workshop student updated successfully.');
    }

    /**
     * Remove the specified workshop student from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $workshopStudent = User::where('user_role', 'workshop participant')->findOrFail($id);
        $workshopStudent->delete();

        return redirect()->route('admin.workshop.index')->with('success', 'Workshop student deleted successfully.');
    }

    /**
     * Convert a workshop student to a regular student.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function convertToRegular($id)
    {
        $workshopStudent = User::where('user_role', 'workshop participant')->findOrFail($id);

        // Generate student ID (format: ST-YYYY-XXXX)
        $studentId = 'ST-' . date('Y') . '-' . rand(1000, 9999);

        // Update user to regular student
        $workshopStudent->update([
            'user_role' => 'regular student',
            'student_id' => $studentId,
            'student_subjects' => $workshopStudent->workshop_completion_subject,
        ]);

        return redirect()->route('admin.workshop.index')->with('success', 'Workshop student converted to regular student successfully.');
    }
}
