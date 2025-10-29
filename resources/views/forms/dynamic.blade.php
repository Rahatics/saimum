@extends('layouts.app')

@section('title', $form->name)

@section('content')
<div class="container mt-5 pt-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-alt me-2"></i>
                        <h4 class="mb-0 fw-bold">{{ $form->name }}</h4>
                    </div>
                </div>
                <div class="card-body p-4 p-md-5">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Display form guide if available --}}
                    @if($form->guide)
                        <div class="alert alert-light rounded-3 mb-4 border border-primary shadow-sm">
                            <h5 class="alert-heading fw-bold mb-3 text-primary">
                                <i class="fas fa-info-circle me-2"></i>গাইডলাইন
                            </h5>
                            <div class="guide-content">
                                @php
                                    // Split guide text by new lines to create row-based layout
                                    $guidelines = array_filter(array_map('trim', explode("\n", $form->guide)));
                                @endphp
                                @if(count($guidelines) > 0)
                                    <div class="row g-2">
                                        @foreach($guidelines as $index => $guideline)
                                            <div class="col-md-6 col-lg-4 mb-2">
                                                <div class="d-flex align-items-start">
                                                    <span class="badge bg-primary rounded-pill me-2 mt-1">{{ $index + 1 }}</span>
                                                    <span class="text-dark">{{ $guideline }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-dark">{{ $form->guide }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    <form action="{{ $form->id == 1 ? route('register.submit') : route('forms.submit', $form) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="dynamicForm">
                        @csrf

                        @php
                            // Define section groups based on field names
                            $sectionGroups = [
                                'personal_info' => [
                                    'names' => ['student_photo', 'student_name_bn', 'student_name_en', 'date_of_birth', 'religion', 'gender', 'nationality', 'blood_group', 'national_id_birth_reg_no'],
                                    'title' => $form->section_names['personal_info'] ?? 'ব্যক্তিগত তথ্য',
                                    'icon' => 'user'
                                ],
                                'parent_info' => [
                                    'names' => ['father_name_bn', 'father_name_en', 'father_occupation', 'father_mobile', 'mother_name_bn', 'mother_name_en', 'mother_occupation', 'mother_mobile'],
                                    'title' => $form->section_names['parent_info'] ?? 'অভিভাবকের তথ্য',
                                    'icon' => 'users'
                                ],
                                'address_info' => [
                                    'names' => ['current_address_line1', 'current_upazila', 'current_district', 'current_division', 'permanent_address_line1', 'permanent_upazila', 'permanent_district', 'permanent_division', 'permanent_house_no'],
                                    'title' => $form->section_names['address_info'] ?? 'ঠিকানা তথ্য',
                                    'icon' => 'map-marker-alt'
                                ],
                                'educational_info' => [
                                    'names' => ['educational_institution', 'class_year', 'roll', 'department_subject', 'transcript_certificate_upload'],
                                    'title' => $form->section_names['educational_info'] ?? 'শিক্ষাগত যোগ্যতা',
                                    'icon' => 'graduation-cap'
                                ],
                                'subjects_interest' => [
                                    'names' => ['subjects_of_interest'],
                                    'title' => $form->section_names['subjects_interest'] ?? 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ',
                                    'icon' => 'book'
                                ],
                                'contact_info' => [
                                    'names' => ['mobile_offline', 'mobile_online', 'email', 'facebook_id'],
                                    'title' => $form->section_names['contact_info'] ?? 'যোগাযোগের তথ্য',
                                    'icon' => 'phone'
                                ],
                                'payment_info' => [
                                    'names' => ['payment_date', 'payment_method', 'transaction_id', 'payment_status', 'due_payment_date'],
                                    'title' => $form->section_names['payment_info'] ?? 'পেমেন্ট তথ্য',
                                    'icon' => 'money-bill'
                                ],
                                'additional_info' => [
                                    'names' => ['previous_event_participation', 'special_skills', 'certificates_of_appreciation', 'comments'],
                                    'title' => $form->section_names['additional_info'] ?? 'অতিরিক্ত তথ্য',
                                    'icon' => 'plus-circle'
                                ]
                            ];

                            // Group fields by section
                            $fieldsBySection = [];
                            $ungroupedFields = [];

                            foreach($form->fields as $field) {
                                // Skip the application_date field as it should be auto-filled
                                if ($field->name === 'application_date') {
                                    continue;
                                }

                                if ($field->visible) {
                                    $placed = false;
                                    foreach($sectionGroups as $sectionKey => $sectionInfo) {
                                        if (in_array($field->name, $sectionInfo['names'])) {
                                            $fieldsBySection[$sectionKey][] = $field;
                                            $placed = true;
                                            break;
                                        }
                                    }
                                    if (!$placed) {
                                        $ungroupedFields[] = $field;
                                    }
                                }
                            }

                            // Add ungrouped fields to a default section
                            if (!empty($ungroupedFields)) {
                                $fieldsBySection['other'] = $ungroupedFields;
                                $sectionGroups['other'] = [
                                    'title' => 'অন্যান্য তথ্য',
                                    'icon' => 'file'
                                ];
                            }

                            $sectionCount = 0;
                        @endphp

                        @foreach($sectionGroups as $sectionKey => $sectionInfo)
                            @if(isset($fieldsBySection[$sectionKey]) && count($fieldsBySection[$sectionKey]) > 0)
                                @php
                                    $sectionCount++;
                                @endphp
                                <div class="section-container mb-5" id="section-{{ $sectionKey }}">
                                    <div class="section-header d-flex align-items-center mb-4 pb-2 border-bottom">
                                        <div class="section-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-{{ $sectionInfo['icon'] }}"></i>
                                        </div>
                                        <h5 class="mb-0 fw-bold text-primary">{{ $sectionInfo['title'] }}</h5>
                                    </div>
                                    <div class="section-content">
                                        @foreach($fieldsBySection[$sectionKey] as $field)
                                            <div class="mb-4 field-container" data-field-name="{{ $field->name }}">
                                                <label for="{{ $field->name }}" class="form-label fw-medium">
                                                    {{ $field->label }}
                                                    @if($field->required)
                                                        <span class="text-danger">*</span>
                                                    @endif
                                                </label>

                                                @switch($field->type)
                                                    @case('text')
                                                    @case('email')
                                                    @case('number')
                                                        <input type="{{ $field->type }}"
                                                               class="form-control form-control-lg rounded-3 shadow-sm"
                                                               id="{{ $field->name }}"
                                                               name="{{ $field->name }}"
                                                               value="{{ old($field->name) }}"
                                                               @if($field->required) required @endif
                                                               @if(!$field->editable) readonly @endif
                                                               placeholder="{{ $field->label }}">
                                                        @break

                                                    @case('date')
                                                        <input type="date"
                                                               class="form-control form-control-lg rounded-3 shadow-sm"
                                                               id="{{ $field->name }}"
                                                               name="{{ $field->name }}"
                                                               value="{{ old($field->name) }}"
                                                               @if($field->required) required @endif
                                                               @if(!$field->editable) readonly @endif>
                                                        @break

                                                    @case('textarea')
                                                        <textarea class="form-control form-control-lg rounded-3 shadow-sm"
                                                                  id="{{ $field->name }}"
                                                                  name="{{ $field->name }}"
                                                                  rows="4"
                                                                  @if($field->required) required @endif
                                                                  @if(!$field->editable) readonly @endif
                                                                  placeholder="{{ $field->label }}">{{ old($field->name) }}</textarea>
                                                        @break

                                                    @case('select')
                                                        <select class="form-select form-select-lg rounded-3 shadow-sm"
                                                                id="{{ $field->name }}"
                                                                name="{{ $field->name }}"
                                                                @if($field->required) required @endif
                                                                @if(!$field->editable) disabled @endif>
                                                            <option value="">নির্বাচন করুন</option>
                                                            @if($field->options)
                                                                @foreach(json_decode($field->options) as $option)
                                                                    <option value="{{ $option }}" {{ old($field->name) == $option ? 'selected' : '' }}>{{ $option }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @break

                                                    @case('checkbox')
                                                        @if($field->name === 'subjects_of_interest')
                                                            {{-- Special handling for subjects_of_interest field --}}
                                                            @php
                                                                $subjects = \App\Models\Subject::all();
                                                            @endphp
                                                            @if($subjects->count() > 0)
                                                                <div class="row g-3">
                                                                    @foreach($subjects as $subject)
                                                                        <div class="col-md-6 col-lg-4">
                                                                            <div class="form-check form-check-lg p-3 border rounded-3 shadow-sm h-100 interactive-checkbox">
                                                                                <input class="form-check-input"
                                                                                       type="checkbox"
                                                                                       id="subject_{{ $subject->id }}"
                                                                                       name="subjects_of_interest[]"
                                                                                       value="{{ $subject->name }}"
                                                                                       @if(is_array(old('subjects_of_interest')) && in_array($subject->name, old('subjects_of_interest'))) checked @endif
                                                                                       @if($field->required) required @endif
                                                                                       @if(!$field->editable) disabled @endif>
                                                                                <label class="form-check-label fw-medium ms-2" for="subject_{{ $subject->id }}">
                                                                                    {{ $subject->name }}
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                <p class="text-muted">No subjects available</p>
                                                            @endif
                                                        @else
                                                            {{-- Regular checkbox field --}}
                                                            <div class="form-check form-check-lg p-3 border rounded-3 shadow-sm interactive-checkbox">
                                                                <input class="form-check-input"
                                                                       type="checkbox"
                                                                       id="{{ $field->name }}"
                                                                       name="{{ $field->name }}"
                                                                       value="1"
                                                                       {{ old($field->name) ? 'checked' : '' }}
                                                                       @if($field->required) required @endif
                                                                       @if(!$field->editable) disabled @endif>
                                                                <label class="form-check-label fw-medium ms-2" for="{{ $field->name }}">
                                                                    {{ $field->label }}
                                                                </label>
                                                            </div>
                                                        @endif
                                                        @break

                                                    @case('file')
                                                        <input type="file"
                                                               class="form-control form-control-lg rounded-3 shadow-sm file-input"
                                                               id="{{ $field->name }}"
                                                               name="{{ $field->name }}"
                                                               @if($field->required) required @endif
                                                               @if(!$field->editable) disabled @endif
                                                               accept="image/*,application/pdf">
                                                        <div class="form-text">ফাইলের সর্বোচ্চ আকার: 2MB</div>
                                                        <div class="file-preview mt-2" id="preview-{{ $field->name }}"></div>
                                                        @break

                                                    @case('subject')
                                                        {{-- Special handling for subject field type --}}
                                                        @php
                                                            $subjects = \App\Models\Subject::all();
                                                        @endphp
                                                        @if($subjects->count() > 0)
                                                            <select class="form-select form-select-lg rounded-3 shadow-sm"
                                                                    id="{{ $field->name }}"
                                                                    name="{{ $field->name }}"
                                                                    @if($field->required) required @endif
                                                                    @if(!$field->editable) disabled @endif>
                                                                <option value="">নির্বাচন করুন</option>
                                                                @foreach($subjects as $subject)
                                                                    <option value="{{ $subject->name }}" {{ old($field->name) == $subject->name ? 'selected' : '' }}>{{ $subject->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <p class="text-muted">No subjects available</p>
                                                        @endif
                                                        @break

                                                    @default
                                                        <input type="text"
                                                               class="form-control form-control-lg rounded-3 shadow-sm"
                                                               id="{{ $field->name }}"
                                                               name="{{ $field->name }}"
                                                               value="{{ old($field->name) }}"
                                                               @if($field->required) required @endif
                                                               @if(!$field->editable) readonly @endif
                                                               placeholder="{{ $field->label }}">
                                                @endswitch

                                                @error($field->name)
                                                    <div class="text-danger small mt-1 error-message">
                                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <div class="d-grid gap-3 d-md-flex justify-content-md-end mt-5 pt-3 border-top">
                            <button type="reset" class="btn btn-outline-secondary btn-lg rounded-pill px-4" id="resetButton">
                                <i class="fas fa-redo me-2"></i>রিসেট
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>আবেদন জমা দিন
                                <span class="spinner-border spinner-border-sm d-none" role="status" id="submitSpinner"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .section-header {
        position: relative;
    }

    .form-label {
        margin-bottom: 0.5rem;
        color: var(--secondary-color);
        font-weight: 500;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(255, 117, 31, 0.25);
    }

    .btn-check:focus + .form-check-label,
    .form-check-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(255, 117, 31, 0.25);
    }

    .field-container {
        transition: all 0.3s ease;
    }

    .field-container:hover {
        transform: translateY(-2px);
    }

    /* Interactive checkbox styling */
    .interactive-checkbox {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid rgba(0, 0, 0, 0.125);
    }

    .interactive-checkbox:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-check-input:checked + .form-check-label {
        color: var(--primary-color);
    }

    /* File input styling */
    .file-input {
        transition: all 0.3s ease;
    }

    .file-input:hover {
        border-color: var(--primary-color);
    }

    .file-preview {
        max-height: 200px;
        overflow: hidden;
        border-radius: 8px;
    }

    .file-preview img {
        max-width: 100%;
        max-height: 200px;
        object-fit: contain;
    }

    /* Responsive design enhancements */
    @media (max-width: 767.98px) {
        .card-body {
            padding: 1.5rem;
        }

        .section-header h5 {
            font-size: 1.1rem;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        .form-control-lg,
        .form-select-lg {
            padding: 0.75rem 1rem;
            font-size: 1rem;
        }

        .section-icon {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }

        .form-check-lg {
            padding: 1rem;
        }

        .form-check-lg .form-check-input {
            transform: scale(1.2);
        }

        .col-md-6.col-lg-4 {
            flex: 0 0 auto;
            width: 100%;
        }
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .col-md-6.col-lg-4 {
            flex: 0 0 auto;
            width: 50%;
        }
    }

    @media (min-width: 992px) {
        .col-md-6.col-lg-4 {
            flex: 0 0 auto;
            width: 33.333333%;
        }
    }

    /* Enhanced focus states for accessibility */
    .form-control:focus,
    .form-select:focus,
    .form-check-input:focus {
        outline: none;
    }

    /* Improved checkbox styling */
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .form-check-input:checked[type=checkbox] {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
    }

    /* Card hover effect - consistent with home page */
    .card {
        border-radius: var(--border-radius);
        border: none;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
        overflow: hidden;
        position: relative;
    }

    .card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 0;
        background: linear-gradient(135deg, rgba(255,117,31,0.05) 0%, rgba(255,117,31,0) 100%);
        transition: var(--transition);
        z-index: 0;
    }

    .card:hover:before {
        height: 100%;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: var(--box-shadow);
    }

    /* Button hover effects - consistent with home page */
    .btn {
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        transition: var(--transition);
        border: none;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
        transition: var(--transition);
        z-index: -1;
    }

    .btn:hover:before {
        width: 100%;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        box-shadow: 0 10px 25px rgba(255, 117, 31, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(255, 117, 31, 0.4);
    }

    .btn-outline-secondary {
        color: var(--text-dark);
        border: 2px solid var(--text-light);
        background: transparent;
    }

    .btn-outline-secondary:hover {
        background: linear-gradient(135deg, var(--text-light) 0%, var(--text-dark) 100%);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    /* Section transition effects */
    .section-container {
        opacity: 1;
        transform: translateY(0);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .section-container:not(:first-child) {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.5s ease forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Staggered animation delays */
    .section-container:nth-child(2) {
        animation-delay: 0.1s;
    }

    .section-container:nth-child(3) {
        animation-delay: 0.2s;
    }

    .section-container:nth-child(4) {
        animation-delay: 0.3s;
    }

    .section-container:nth-child(5) {
        animation-delay: 0.4s;
    }

    /* Error message styling */
    .error-message {
        display: flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background-color: rgba(220, 53, 69, 0.1);
        border-radius: 0.375rem;
        margin-top: 0.5rem !important;
        border-left: 3px solid #dc3545;
    }

    /* Validation styling */
    .is-valid {
        border-color: #198754 !important;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25) !important;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !important;
    }

    /* Progress indicator for form submission */
    .submitting {
        opacity: 0.7;
        pointer-events: none;
    }

    /* Validation summary */
    .validation-summary {
        background-color: rgba(220, 53, 69, 0.1);
        border-left: 4px solid #dc3545;
        border-radius: 0.375rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .validation-summary ul {
        margin-bottom: 0;
        padding-left: 1.5rem;
    }

    .validation-summary li {
        margin-bottom: 0.25rem;
    }

    /* Consistent typography with home page */
    h5 {
        font-weight: 800;
        color: var(--secondary-color);
        letter-spacing: -0.5px;
    }

    /* Consistent rounded corners */
    .rounded-3 {
        border-radius: 8px !important;
    }

    .rounded-4 {
        border-radius: var(--border-radius) !important;
    }

    /* Consistent shadow effects */
    .shadow-sm {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
    }

    .shadow-lg {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // File preview functionality
        document.querySelectorAll('.file-input').forEach(input => {
            input.addEventListener('change', function() {
                const fileName = this.getAttribute('name');
                const previewContainer = document.getElementById('preview-' + fileName);
                previewContainer.innerHTML = '';

                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'img-fluid';
                            previewContainer.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    } else {
                        previewContainer.innerHTML = '<div class="alert alert-info">ফাইল আপলোড হয়েছে: ' + file.name + '</div>';
                    }
                }
            });
        });

        // Form submission handling
        const form = document.getElementById('dynamicForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitSpinner = document.getElementById('submitSpinner');

        // Show validation errors on page load if they exist
        const errorFields = document.querySelectorAll('.error-message');
        errorFields.forEach(error => {
            const fieldName = error.closest('.field-container').getAttribute('data-field-name');
            const input = document.getElementById(fieldName);
            if (input) {
                input.classList.add('is-invalid');
                // Also mark the parent container as invalid for better styling
                input.closest('.field-container').classList.add('has-error');
            }

            // For checkbox arrays, we need to handle them specially
            if (fieldName === 'subjects_of_interest') {
                const checkboxes = document.querySelectorAll('input[name="subjects_of_interest[]"]');
                checkboxes.forEach(checkbox => {
                    checkbox.classList.add('is-invalid');
                    checkbox.closest('.field-container').classList.add('has-error');
                });
            }
        });

        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            // Validation on blur
            input.addEventListener('blur', function() {
                validateField(this);
            });

            // Validation on input for email and number fields
            if (input.type === 'email' || input.type === 'number') {
                input.addEventListener('input', function() {
                    // Clear previous validation state when user starts typing
                    if (this.classList.contains('is-invalid')) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                        this.closest('.field-container').classList.remove('has-error');
                    }
                });
            }
        });

        // Special handling for checkbox arrays
        const checkboxGroups = {};
        document.querySelectorAll('input[type="checkbox"][name]').forEach(checkbox => {
            const name = checkbox.name;
            if (name.includes('[]')) {
                if (!checkboxGroups[name]) {
                    checkboxGroups[name] = [];
                }
                checkboxGroups[name].push(checkbox);

                checkbox.addEventListener('change', function() {
                    validateCheckboxGroup(name);
                });
            }
        });

        // Form submission validation
        form.addEventListener('submit', function(e) {
            // Validate all required fields
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(field => {
                if (!validateField(field)) {
                    isValid = false;
                }
            });

            // Validate checkbox groups
            for (const groupName in checkboxGroups) {
                if (!validateCheckboxGroup(groupName)) {
                    isValid = false;
                }
            }

            // If form is not valid, prevent submission
            if (!isValid) {
                e.preventDefault();

                // Scroll to first error
                const firstError = form.querySelector('.is-invalid, .has-error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }

                return false;
            }

            // Show loading state
            submitBtn.classList.add('submitting');
            submitSpinner.classList.remove('d-none');

            // Disable the submit button to prevent double submission
            submitBtn.disabled = true;
        });

        // Reset button functionality
        const resetButton = document.getElementById('resetButton');
        resetButton.addEventListener('click', function() {
            // Clear all file previews
            document.querySelectorAll('.file-preview').forEach(preview => {
                preview.innerHTML = '';
            });

            // Reset form
            form.reset();

            // Clear all validation states
            form.querySelectorAll('.is-valid, .is-invalid, .has-error').forEach(element => {
                element.classList.remove('is-valid', 'is-invalid', 'has-error');
            });
        });

        // Add focus effects to interactive elements
        document.querySelectorAll('input, select, textarea').forEach(element => {
            element.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });

            element.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Add hover effects to checkboxes
        document.querySelectorAll('.interactive-checkbox').forEach(checkbox => {
            checkbox.addEventListener('mouseenter', function() {
                this.style.borderColor = 'var(--primary-color)';
            });

            checkbox.addEventListener('mouseleave', function() {
                this.style.borderColor = '';
            });
        });

        // Field validation function
        function validateField(field) {
            // Clear previous validation state
            field.classList.remove('is-valid', 'is-invalid');
            const fieldContainer = field.closest('.field-container');
            if (fieldContainer) {
                fieldContainer.classList.remove('has-error');
            }

            // Check if field is required
            if (field.hasAttribute('required')) {
                // Special handling for checkbox arrays
                if (field.type === 'checkbox' && field.name.includes('[]')) {
                    return validateCheckboxGroup(field.name); // This will be handled by the group validator
                }

                // Regular field validation
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    if (fieldContainer) {
                        fieldContainer.classList.add('has-error');
                    }
                    return false;
                }

                // Email validation
                if (field.type === 'email') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(field.value)) {
                        field.classList.add('is-invalid');
                        if (fieldContainer) {
                            fieldContainer.classList.add('has-error');
                        }
                        return false;
                    }
                }

                // Number validation
                if (field.type === 'number') {
                    if (isNaN(field.value) || field.value.trim() === '') {
                        field.classList.add('is-invalid');
                        if (fieldContainer) {
                            fieldContainer.classList.add('has-error');
                        }
                        return false;
                    }
                }

                // If we get here, the field is valid
                field.classList.add('is-valid');
                return true;
            }

            // For non-required fields, only validate if they have a value
            if (field.value.trim()) {
                // Email validation for non-required fields
                if (field.type === 'email') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(field.value)) {
                        field.classList.add('is-invalid');
                        if (fieldContainer) {
                            fieldContainer.classList.add('has-error');
                        }
                        return false;
                    }
                }

                // Number validation for non-required fields
                if (field.type === 'number') {
                    if (isNaN(field.value)) {
                        field.classList.add('is-invalid');
                        if (fieldContainer) {
                            fieldContainer.classList.add('has-error');
                        }
                        return false;
                    }
                }

                // If we get here, the field is valid
                field.classList.add('is-valid');
            }

            return true;
        }

        // Checkbox group validation function
        function validateCheckboxGroup(groupName) {
            const checkboxes = document.querySelectorAll(`input[name="${groupName}"]`);
            const fieldContainer = checkboxes[0]?.closest('.field-container');

            // Clear previous validation state
            checkboxes.forEach(checkbox => {
                checkbox.classList.remove('is-valid', 'is-invalid');
            });
            if (fieldContainer) {
                fieldContainer.classList.remove('has-error');
            }

            // Check if any checkbox in the group is required
            const requiredCheckbox = Array.from(checkboxes).find(cb => cb.hasAttribute('required'));
            if (requiredCheckbox) {
                // Check if at least one checkbox is checked
                const isChecked = Array.from(checkboxes).some(cb => cb.checked);
                if (!isChecked) {
                    // Mark all checkboxes in the group as invalid
                    checkboxes.forEach(checkbox => {
                        checkbox.classList.add('is-invalid');
                    });
                    if (fieldContainer) {
                        fieldContainer.classList.add('has-error');
                    }
                    return false;
                } else {
                    // Mark all checkboxes in the group as valid
                    checkboxes.forEach(checkbox => {
                        checkbox.classList.add('is-valid');
                    });
                    return true;
                }
            }

            return true;
        }
    });
</script>
@endsection
