<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegularStudentController extends Controller
{
    /**
     * Display a listing of regular students.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $regularStudents = User::where('user_role', 'regular student')->get();
        return view('admin.regular-students.index', compact('regularStudents'));
    }

    /**
     * Display the specified regular student.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $regularStudent = User::where('user_role', 'regular student')->findOrFail($id);
        return view('admin.regular-students.show', compact('regularStudent'));
    }

    /**
     * Show the form for editing the specified regular student.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $regularStudent = User::where('user_role', 'regular student')->findOrFail($id);
        return view('admin.regular-students.edit', compact('regularStudent'));
    }

    /**
     * Update the specified regular student in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'student_id' => 'required|string|max:255',
            'student_subjects' => 'required|string|max:255',
        ]);

        $regularStudent = User::where('user_role', 'regular student')->findOrFail($id);

        $regularStudent->update($validatedData);

        return redirect()->route('admin.regular-students.index')->with('success', 'Regular student updated successfully.');
    }
}
