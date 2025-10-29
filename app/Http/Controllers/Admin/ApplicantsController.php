<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ApplicantsController extends Controller
{
    /**
     * Display a listing of applicants.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get all users with applicant role
        $applicants = User::where('user_role', 'applicant')->get();

        return view('admin.applicants.index', compact('applicants'));
    }

    /**
     * Display the specified applicant.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $applicant = User::where('user_role', 'applicant')->findOrFail($id);

        return view('admin.applicants.show', compact('applicant'));
    }
}
