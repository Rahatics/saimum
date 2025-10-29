<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function forms()
    {
        return view('admin.forms');
    }

    public function editForm($form)
    {
        // In a real application, you would fetch the form data from the database
        return view('admin.forms.edit');
    }

    public function previewForm($form)
    {
        // In a real application, you would fetch the form data from the database
        return view('admin.forms.preview');
    }
}
