<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\Admin\FormController as AdminFormController;
use App\Http\Controllers\Admin\FormFieldController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\WorkshopController;
use App\Http\Controllers\Admin\RegularStudentController;
use App\Http\Controllers\Admin\ApplicantsController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Test route to check if form exists
Route::get('/test-form', function () {
    $form = \App\Models\Form::find(1);
    if ($form) {
        return response()->json([
            'id' => $form->id,
            'name' => $form->name,
            'is_active' => $form->is_active,
            'fields_count' => $form->fields()->count()
        ]);
    } else {
        return response()->json(['error' => 'Form not found']);
    }
});

// Public registration route - shows dynamic form with ID 1
Route::get('/register', [FormController::class, 'show'])->defaults('form', 1)->name('register');
Route::post('/register', [FormController::class, 'submit'])->defaults('form', 1)->name('register.submit');

// Public application form routes
Route::get('/apply', [ApplicationController::class, 'create'])->name('application.form');
Route::get('/apply/{form}', [FormController::class, 'show'])->name('forms.show');
Route::post('/apply/{form}', [FormController::class, 'submit'])->name('forms.submit');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('fieldedit/{field}', [FieldController::class, 'edit'])->name('fieldedit');
    Route::put('fieldedit/{field}', [FieldController::class, 'update'])->name('fieldedit.update');
    Route::delete('fieldedit/{field}', [FieldController::class, 'destroy'])->name('fieldedit.destroy');
    Route::post('fieldedit/{field}/save-as-template', [FieldController::class, 'saveAsTemplate'])->name('fieldedit.saveAsTemplate');
    Route::post('field-templates', [FieldController::class, 'createTemplate'])->name('field-templates.create');
    Route::resource('forms', AdminFormController::class);
    Route::post('forms/{form}/toggle-active', [AdminFormController::class, 'toggleActive'])->name('forms.toggleActive');
    Route::put('forms/{form}/section-names', [AdminFormController::class, 'updateSectionNames'])->name('forms.section-names.update');
    Route::get('forms/{form}/fields/create', [FormFieldController::class, 'create'])->name('forms.fields.create');
    Route::post('forms/{form}/fields', [FormFieldController::class, 'store'])->name('forms.fields.store');
    Route::get('forms/{form}/fields/{field}/edit', [FormFieldController::class, 'edit'])->name('forms.fields.edit');
    Route::put('forms/{form}/fields/{field}', [FormFieldController::class, 'update'])->name('forms.fields.update');
    Route::delete('forms/{form}/fields/{field}', [FormFieldController::class, 'destroy'])->name('forms.fields.destroy');
    Route::put('forms/{form}/fields-bulk-update', [FormFieldController::class, 'bulkUpdate'])->name('forms.fields.bulk-update');
    Route::resource('subjects', SubjectController::class);
    Route::resource('applicants', ApplicantsController::class);
    Route::resource('users', UserController::class);
    Route::resource('workshop', WorkshopController::class);
    Route::post('/workshop/{id}/convert-to-regular', [WorkshopController::class, 'convertToRegular'])->name('workshop.convertToRegular');
    Route::resource('regular-students', RegularStudentController::class);
});

require __DIR__.'/auth.php';
