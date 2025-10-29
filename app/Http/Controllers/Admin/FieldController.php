<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormField;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    /**
     * Show the field edit page.
     *
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\View\View
     */
    public function edit(FormField $field)
    {
        return view('admin.fields.edit', compact('field'));
    }

    /**
     * Update the specified field.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, FormField $field)
    {
        $validatedData = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:text,number,email,date,textarea,select,checkbox,radio,file,location_division,location_district,location_upazila,subject',
            'required' => 'nullable|boolean',
            'visible' => 'nullable|boolean',
            'editable' => 'nullable|boolean',
            'options' => 'nullable|string',
        ]);

        // Add options for select, checkbox, radio types
        if (in_array($validatedData['type'], ['select', 'checkbox', 'radio']) && !empty($validatedData['options'])) {
            $validatedData['options'] = array_map('trim', explode("\n", $validatedData['options']));
        }

        $field->update($validatedData);

        return redirect()->route('admin.fieldedit', $field)->with('success', 'Field updated successfully.');
    }

    /**
     * Remove the specified field.
     *
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(FormField $field)
    {
        $field->delete();

        return redirect()->route('admin.forms.index')->with('success', 'Field deleted successfully.');
    }

    /**
     * Save field as template.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveAsTemplate(Request $request, FormField $field)
    {
        // Mark the field as a template
        $field->update(['is_template' => true]);

        return response()->json(['success' => true, 'message' => 'Field saved as template successfully.']);
    }

    /**
     * Create a new field template.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createTemplate(Request $request)
    {
        $validatedData = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:text,number,email,date,textarea,select,checkbox,radio,file,location_division,location_district,location_upazila,subject',
            'required' => 'nullable|boolean',
            'visible' => 'nullable|boolean',
            'editable' => 'nullable|boolean',
            'options' => 'nullable|string',
        ]);

        // Add options for select, checkbox, radio types
        if (in_array($validatedData['type'], ['select', 'checkbox', 'radio']) && !empty($validatedData['options'])) {
            $validatedData['options'] = array_map('trim', explode("\n", $validatedData['options']));
        }

        // Mark as template
        $validatedData['is_template'] = true;

        $field = FormField::create($validatedData);

        return response()->json(['success' => true, 'message' => 'Template created successfully.', 'field' => $field]);
    }
}
