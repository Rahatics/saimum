<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\FormField;

class FormController extends Controller
{
    /**
     * Display a listing of the forms.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $forms = Form::with('fields')->get();
        return view('admin.forms.index', compact('forms'));
    }

    /**
     * Show the form for creating a new form.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.forms.create');
    }

    /**
     * Store a newly created form in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'guide' => 'nullable|string',
            'is_active' => 'boolean',
            'registration_prefix' => 'nullable|string|max:10',
            'registration_start' => 'nullable|integer',
            'registration_end' => 'nullable|integer',
            'form_fee' => 'nullable|numeric|min:0',
        ]);

        $form = Form::create($validatedData);

        return redirect()->route('admin.forms.index')->with('success', 'ফর্মটি সফলভাবে তৈরি হয়েছে।');
    }

    /**
     * Display the specified form.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function show(Form $form)
    {
        $form->load('fields');
        return view('admin.forms.show', compact('form'));
    }

    /**
     * Show the form for editing the specified form.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function edit(Form $form)
    {
        return view('admin.forms.edit', compact('form'));
    }

    /**
     * Update the specified form in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Form $form)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'guide' => 'nullable|string',
            'is_active' => 'boolean',
            'registration_prefix' => 'nullable|string|max:10',
            'registration_start' => 'nullable|integer',
            'registration_end' => 'nullable|integer',
            'form_fee' => 'nullable|numeric|min:0',
        ]);

        $form->update($validatedData);

        return redirect()->route('admin.forms.index')->with('success', 'ফর্মটি সফলভাবে আপডেট হয়েছে।');
    }

    /**
     * Update only the section names of the specified form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function updateSectionNames(Request $request, Form $form)
    {
        $validatedData = $request->validate([
            'section_names' => 'nullable|array',
            'section_names.personal_info' => 'nullable|string|max:255',
            'section_names.parent_info' => 'nullable|string|max:255',
            'section_names.address_info' => 'nullable|string|max:255',
            'section_names.educational_info' => 'nullable|string|max:255',
            'section_names.subjects_interest' => 'nullable|string|max:255',
            'section_names.contact_info' => 'nullable|string|max:255',
        ]);

        $form->update($validatedData);

        return redirect()->route('admin.forms.edit', $form)->with('success', 'সেকশন নামগুলি সফলভাবে আপডেট হয়েছে।');
    }

    /**
     * Remove the specified form from storage.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function destroy(Form $form)
    {
        $form->delete();

        return redirect()->route('admin.forms.index')->with('success', 'ফর্মটি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * Toggle the active status of the form.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function toggleActive(Form $form)
    {
        $form->is_active = !$form->is_active;
        $form->save();

        return redirect()->route('admin.forms.index')->with('success', 'ফর্মের অবস্থা সফলভাবে পরিবর্তন হয়েছে।');
    }
}
