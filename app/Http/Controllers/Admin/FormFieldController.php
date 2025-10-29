<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\FormField;

class FormFieldController extends Controller
{
    /**
     * Show the form for creating a new field.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function create(Form $form)
    {
        return view('admin.form-fields.create', compact('form'));
    }

    /**
     * Store a newly created field in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Form $form)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|string|in:text,email,number,date,textarea,select,checkbox,radio,file,location_division,location_district,location_upazila,subject',
            'options' => 'nullable|string',
            'required' => 'boolean',
            'visible' => 'boolean',
            'editable' => 'boolean',
            'sort_order' => 'integer',
        ]);

        // Convert options to JSON if provided
        if (!empty($validatedData['options'])) {
            $options = explode(',', $validatedData['options']);
            $validatedData['options'] = json_encode($options);
        }

        // Add form_id
        $validatedData['form_id'] = $form->id;

        FormField::create($validatedData);

        return redirect()->route('admin.forms.edit', $form)->with('success', 'ফিল্ডটি সফলভাবে তৈরি হয়েছে।');
    }

    /**
     * Show the form for editing the specified field.
     *
     * @param  \App\Models\Form  $form
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\Response
     */
    public function edit(Form $form, FormField $field)
    {
        return view('admin.form-fields.edit', compact('form', 'field'));
    }

    /**
     * Update the specified field in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Form $form, FormField $field)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|string|in:text,email,number,date,textarea,select,checkbox,radio,file,location_division,location_district,location_upazila,subject',
            'options' => 'nullable|string',
            'required' => 'boolean',
            'visible' => 'boolean',
            'editable' => 'boolean',
            'sort_order' => 'integer',
        ]);

        // Convert options to JSON if provided
        if (!empty($validatedData['options'])) {
            $options = explode(',', $validatedData['options']);
            $validatedData['options'] = json_encode($options);
        } else {
            $validatedData['options'] = null;
        }

        $field->update($validatedData);

        return redirect()->route('admin.forms.edit', $form)->with('success', 'ফিল্ডটি সফলভাবে আপডেট হয়েছে।');
    }

    /**
     * Remove the specified field from storage.
     *
     * @param  \App\Models\Form  $form
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\Response
     */
    public function destroy(Form $form, FormField $field)
    {
        $field->delete();

        return redirect()->route('admin.forms.edit', $form)->with('success', 'ফিল্ডটি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * Bulk update fields.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\Response
     */
    public function bulkUpdate(Request $request, Form $form)
    {
        $fieldsData = $request->input('fields', []);

        foreach ($fieldsData as $fieldId => $fieldData) {
            $field = FormField::find($fieldId);
            if ($field && $field->form_id == $form->id) {
                $field->update([
                    'required' => isset($fieldData['required']) ? true : false,
                    'visible' => isset($fieldData['visible']) ? true : false,
                    'editable' => isset($fieldData['editable']) ? true : false,
                    'sort_order' => $fieldData['sort_order'] ?? $field->sort_order,
                ]);
            }
        }

        return redirect()->route('admin.forms.edit', $form)->with('success', 'ফিল্ডসমূহ সফলভাবে আপডেট হয়েছে।');
    }
}
