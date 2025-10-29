@extends('layouts.admin')

@section('title', 'ফর্ম সম্পাদনা')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Form Basic Information Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>ফর্মের মৌলিক তথ্য
                    </h4>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>দুঃখিত! কিছু ত্রুটি রয়েছে</h5>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.forms.update', $form) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">ফর্মের নাম *</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $form->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="is_active" class="form-label">অবস্থা</label>
                                    <select class="form-select" id="is_active" name="is_active">
                                        <option value="1" {{ old('is_active', $form->is_active) ? 'selected' : '' }}>সক্রিয়</option>
                                        <option value="0" {{ old('is_active', $form->is_active) ? '' : 'selected' }}>নিষ্ক্রিয়</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">বর্ণনা</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $form->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="guide" class="form-label">Guide</label>
                            <textarea class="form-control" id="guide" name="guide" rows="3">{{ old('guide', $form->guide) }}</textarea>
                            <div class="form-text">This guide will be displayed to users when filling out the form.</div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.forms.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> ফিরে যান
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> আপডেট করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Section Names Configuration -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-tags me-2"></i>সেকশনের নাম কনফিগারেশন
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.forms.section-names.update', $form) }}" method="POST">
                        @method('PUT')
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section_personal_info" class="form-label">ব্যক্তিগত তথ্য</label>
                                    <input type="text" class="form-control" id="section_personal_info" name="section_names[personal_info]" value="{{ old('section_names.personal_info', $form->section_names['personal_info'] ?? 'ব্যক্তিগত তথ্য') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section_parent_info" class="form-label">অভিভাবকের তথ্য</label>
                                    <input type="text" class="form-control" id="section_parent_info" name="section_names[parent_info]" value="{{ old('section_names.parent_info', $form->section_names['parent_info'] ?? 'অভিভাবকের তথ্য') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section_address_info" class="form-label">ঠিকানা তথ্য</label>
                                    <input type="text" class="form-control" id="section_address_info" name="section_names[address_info]" value="{{ old('section_names.address_info', $form->section_names['address_info'] ?? 'ঠিকানা তথ্য') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section_educational_info" class="form-label">শিক্ষাগত যোগ্যতা</label>
                                    <input type="text" class="form-control" id="section_educational_info" name="section_names[educational_info]" value="{{ old('section_names.educational_info', $form->section_names['educational_info'] ?? 'শিক্ষাগত যোগ্যতা') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section_subjects_interest" class="form-label">ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ</label>
                                    <input type="text" class="form-control" id="section_subjects_interest" name="section_names[subjects_interest]" value="{{ old('section_names.subjects_interest', $form->section_names['subjects_interest'] ?? 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section_contact_info" class="form-label">যোগাযোগের তথ্য</label>
                                    <input type="text" class="form-control" id="section_contact_info" name="section_names[contact_info]" value="{{ old('section_names.contact_info', $form->section_names['contact_info'] ?? 'যোগাযোগের তথ্য') }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save"></i> সেকশন নাম আপডেট করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Registration Settings Section -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-cog me-2"></i>রেজিস্ট্রেশন সেটিংস
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.forms.update', $form) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="registration_prefix" class="form-label">রেজিস্ট্রেশন প্রিফিক্স</label>
                                    <input type="text" class="form-control" id="registration_prefix" name="registration_prefix" value="{{ old('registration_prefix', $form->registration_prefix) }}" maxlength="10">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="registration_start" class="form-label">রেজিস্ট্রেশন শুরু নম্বর</label>
                                    <input type="number" class="form-control" id="registration_start" name="registration_start" value="{{ old('registration_start', $form->registration_start) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="registration_end" class="form-label">রেজিস্ট্রেশন শেষ নম্বর</label>
                                    <input type="number" class="form-control" id="registration_end" name="registration_end" value="{{ old('registration_end', $form->registration_end) }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="form_fee" class="form-label">ফর্ম ফি (টাকা)</label>
                            <input type="number" class="form-control" id="form_fee" name="form_fee" value="{{ old('form_fee', $form->form_fee) }}" step="0.01" min="0">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-save"></i> সেটিংস আপডেট করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form Fields Section -->
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>ফর্ম ফিল্ডসমূহ
                    </h4>
                    <a href="{{ route('admin.forms.fields.create', $form) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> নতুন ফিল্ড
                    </a>
                </div>
                <div class="card-body">
                    @if($form->fields->count() > 0)
                        <form action="{{ route('admin.forms.fields.bulk-update', $form) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Personal Information Section -->
                            <div class="section mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3 text-primary">
                                    <i class="fas fa-user me-2"></i>{{ $form->section_names['personal_info'] ?? 'ব্যক্তিগত তথ্য' }}
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>নাম</th>
                                                <th>লেবেল</th>
                                                <th>টাইপ</th>
                                                <th>প্রয়োজনীয়</th>
                                                <th>দৃশ্যমান</th>
                                                <th>সম্পাদনাযোগ্য</th>
                                                <th>ক্রম</th>
                                                <th>ক্রিয়াকলাপ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($form->fields->sortBy('sort_order') as $field)
                                                @if(in_array($field->name, ['student_photo', 'student_name_bn', 'student_name_en', 'date_of_birth', 'religion', 'gender', 'nationality', 'blood_group', 'national_id_birth_reg_no']))
                                                    <tr>
                                                        <td>{{ $field->name }}</td>
                                                        <td>{{ $field->label }}</td>
                                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="required_{{ $field->id }}" name="fields[{{ $field->id }}][required]" value="1" {{ $field->required ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="required_{{ $field->id }}">প্রয়োজনীয়</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="visible_{{ $field->id }}" name="fields[{{ $field->id }}][visible]" value="1" {{ $field->visible ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="visible_{{ $field->id }}">দৃশ্যমান</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="editable_{{ $field->id }}" name="fields[{{ $field->id }}][editable]" value="1" {{ $field->editable ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="editable_{{ $field->id }}">সম্পাদনাযোগ্য</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" name="fields[{{ $field->id }}][sort_order]" value="{{ $field->sort_order }}" style="width: 80px;">
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('admin.forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Parent Information Section -->
                            <div class="section mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3 text-primary">
                                    <i class="fas fa-users me-2"></i>{{ $form->section_names['parent_info'] ?? 'অভিভাবকের তথ্য' }}
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>নাম</th>
                                                <th>লেবেল</th>
                                                <th>টাইপ</th>
                                                <th>প্রয়োজনীয়</th>
                                                <th>দৃশ্যমান</th>
                                                <th>সম্পাদনাযোগ্য</th>
                                                <th>ক্রম</th>
                                                <th>ক্রিয়াকলাপ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($form->fields->sortBy('sort_order') as $field)
                                                @if(in_array($field->name, ['father_name_bn', 'father_name_en', 'father_occupation', 'father_mobile', 'mother_name_bn', 'mother_name_en', 'mother_occupation', 'mother_mobile']))
                                                    <tr>
                                                        <td>{{ $field->name }}</td>
                                                        <td>{{ $field->label }}</td>
                                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="required_{{ $field->id }}" name="fields[{{ $field->id }}][required]" value="1" {{ $field->required ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="required_{{ $field->id }}">প্রয়োজনীয়</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="visible_{{ $field->id }}" name="fields[{{ $field->id }}][visible]" value="1" {{ $field->visible ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="visible_{{ $field->id }}">দৃশ্যমান</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="editable_{{ $field->id }}" name="fields[{{ $field->id }}][editable]" value="1" {{ $field->editable ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="editable_{{ $field->id }}">সম্পাদনাযোগ্য</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" name="fields[{{ $field->id }}][sort_order]" value="{{ $field->sort_order }}" style="width: 80px;">
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('admin.forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Address Information Section -->
                            <div class="section mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3 text-primary">
                                    <i class="fas fa-map-marker-alt me-2"></i>{{ $form->section_names['address_info'] ?? 'ঠিকানা তথ্য' }}
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>নাম</th>
                                                <th>লেবেল</th>
                                                <th>টাইপ</th>
                                                <th>প্রয়োজনীয়</th>
                                                <th>দৃশ্যমান</th>
                                                <th>সম্পাদনাযোগ্য</th>
                                                <th>ক্রম</th>
                                                <th>ক্রিয়াকলাপ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($form->fields->sortBy('sort_order') as $field)
                                                @if(in_array($field->name, ['current_address_line1', 'current_upazila', 'current_district', 'current_division', 'permanent_address_line1', 'permanent_upazila', 'permanent_district', 'permanent_division']))
                                                    <tr>
                                                        <td>{{ $field->name }}</td>
                                                        <td>{{ $field->label }}</td>
                                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="required_{{ $field->id }}" name="fields[{{ $field->id }}][required]" value="1" {{ $field->required ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="required_{{ $field->id }}">প্রয়োজনীয়</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="visible_{{ $field->id }}" name="fields[{{ $field->id }}][visible]" value="1" {{ $field->visible ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="visible_{{ $field->id }}">দৃশ্যমান</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="editable_{{ $field->id }}" name="fields[{{ $field->id }}][editable]" value="1" {{ $field->editable ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="editable_{{ $field->id }}">সম্পাদনাযোগ্য</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" name="fields[{{ $field->id }}][sort_order]" value="{{ $field->sort_order }}" style="width: 80px;">
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('admin.forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Educational Information Section -->
                            <div class="section mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3 text-primary">
                                    <i class="fas fa-graduation-cap me-2"></i>{{ $form->section_names['educational_info'] ?? 'শিক্ষাগত যোগ্যতা' }}
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>নাম</th>
                                                <th>লেবেল</th>
                                                <th>টাইপ</th>
                                                <th>প্রয়োজনীয়</th>
                                                <th>দৃশ্যমান</th>
                                                <th>সম্পাদনাযোগ্য</th>
                                                <th>ক্রম</th>
                                                <th>ক্রিয়াকলাপ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($form->fields->sortBy('sort_order') as $field)
                                                @if(in_array($field->name, ['educational_institution', 'class_year', 'roll', 'department_subject']))
                                                    <tr>
                                                        <td>{{ $field->name }}</td>
                                                        <td>{{ $field->label }}</td>
                                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="required_{{ $field->id }}" name="fields[{{ $field->id }}][required]" value="1" {{ $field->required ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="required_{{ $field->id }}">প্রয়োজনীয়</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="visible_{{ $field->id }}" name="fields[{{ $field->id }}][visible]" value="1" {{ $field->visible ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="visible_{{ $field->id }}">দৃশ্যমান</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="editable_{{ $field->id }}" name="fields[{{ $field->id }}][editable]" value="1" {{ $field->editable ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="editable_{{ $field->id }}">সম্পাদনাযোগ্য</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" name="fields[{{ $field->id }}][sort_order]" value="{{ $field->sort_order }}" style="width: 80px;">
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('admin.forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Subjects of Interest Section -->
                            <div class="section mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3 text-primary">
                                    <i class="fas fa-book me-2"></i>{{ $form->section_names['subjects_interest'] ?? 'ভর্তি সঙ্ক্রান্ত সেকসনে যে যে বিষয়ে আগ্রহ' }}
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>নাম</th>
                                                <th>লেবেল</th>
                                                <th>টাইপ</th>
                                                <th>প্রয়োজনীয়</th>
                                                <th>দৃশ্যমান</th>
                                                <th>সম্পাদনাযোগ্য</th>
                                                <th>ক্রম</th>
                                                <th>ক্রিয়াকলাপ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($form->fields->sortBy('sort_order') as $field)
                                                @if($field->name === 'subjects_of_interest')
                                                    <tr>
                                                        <td>{{ $field->name }}</td>
                                                        <td>{{ $field->label }}</td>
                                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="required_{{ $field->id }}" name="fields[{{ $field->id }}][required]" value="1" {{ $field->required ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="required_{{ $field->id }}">প্রয়োজনীয়</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="visible_{{ $field->id }}" name="fields[{{ $field->id }}][visible]" value="1" {{ $field->visible ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="visible_{{ $field->id }}">দৃশ্যমান</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="editable_{{ $field->id }}" name="fields[{{ $field->id }}][editable]" value="1" {{ $field->editable ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="editable_{{ $field->id }}">সম্পাদনাযোগ্য</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" name="fields[{{ $field->id }}][sort_order]" value="{{ $field->sort_order }}" style="width: 80px;">
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('admin.forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Contact Information Section -->
                            <div class="section mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3 text-primary">
                                    <i class="fas fa-phone me-2"></i>{{ $form->section_names['contact_info'] ?? 'যোগাযোগের তথ্য' }}
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>নাম</th>
                                                <th>লেবেল</th>
                                                <th>টাইপ</th>
                                                <th>প্রয়োজনীয়</th>
                                                <th>দৃশ্যমান</th>
                                                <th>সম্পাদনাযোগ্য</th>
                                                <th>ক্রম</th>
                                                <th>ক্রিয়াকলাপ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($form->fields->sortBy('sort_order') as $field)
                                                @if(in_array($field->name, ['mobile_offline', 'mobile_online', 'email', 'facebook_id']))
                                                    <tr>
                                                        <td>{{ $field->name }}</td>
                                                        <td>{{ $field->label }}</td>
                                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="required_{{ $field->id }}" name="fields[{{ $field->id }}][required]" value="1" {{ $field->required ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="required_{{ $field->id }}">প্রয়োজনীয়</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="visible_{{ $field->id }}" name="fields[{{ $field->id }}][visible]" value="1" {{ $field->visible ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="visible_{{ $field->id }}">দৃশ্যমান</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="editable_{{ $field->id }}" name="fields[{{ $field->id }}][editable]" value="1" {{ $field->editable ? 'checked' : '' }}>
                                                                <label class="form-check-label" for="editable_{{ $field->id }}">সম্পাদনাযোগ্য</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" name="fields[{{ $field->id }}][sort_order]" value="{{ $field->sort_order }}" style="width: 80px;">
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('admin.forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-warning">
                                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> সব আপডেট করুন
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="mb-3">এখনও কোন ফিল্ড যোগ করা হয়নি</h5>
                            <p class="text-muted mb-4">আপনার ফর্মে নতুন ফিল্ড যোগ করুন</p>
                            <a href="{{ route('admin.forms.fields.create', $form) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> প্রথম ফিল্ড যোগ করুন
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Counter for new fields
        let fieldCounter = document.querySelectorAll('.field-item').length;

        // Add field button click handler
        document.getElementById('addFieldBtn').addEventListener('click', function() {
            const template = document.getElementById('fieldTemplate');
            const clone = template.cloneNode(true);
            clone.style.display = 'block';
            clone.id = '';

            // Generate unique ID for the new field
            const uniqueId = 'field_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
            clone.querySelector('.field-id').value = uniqueId;

            // Set default title
            const fieldTitle = clone.querySelector('.field-title');
            fieldTitle.textContent = 'নতুন ফিল্ড';

            // Add event listeners to the new field
            addFieldEventListeners(clone, fieldCounter);

            // Add hidden inputs for form submission
            addHiddenInputs(clone, fieldCounter, uniqueId);

            // Append to container
            document.getElementById('formFieldsContainer').appendChild(clone);

            fieldCounter++;
        });

        // Create new template button click handler
        document.getElementById('createNewTemplateBtn').addEventListener('click', function() {
            // Trigger add field button to create a new field
            document.getElementById('addFieldBtn').click();

            // Show a message to save the form to create the template
            alert('নতুন ফিল্ড যোগ করা হয়েছে। ফর্মটি সংরক্ষণ করলে এটি টেমপ্লেট হিসেবে সংরক্ষিত হবে।');
        });

        // Add template button click handler
        document.querySelectorAll('.add-template-btn').forEach(function(button) {
            button.addEventListener('click', function() {
                const templateItem = this.closest('.field-template-item');
                const templateData = JSON.parse(templateItem.getAttribute('data-template'));

                // Create a new field based on the template
                const template = document.getElementById('fieldTemplate');
                const clone = template.cloneNode(true);
                clone.style.display = 'block';
                clone.id = '';

                // Generate unique ID for the new field
                const uniqueId = 'field_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
                clone.querySelector('.field-id').value = uniqueId;

                // Set field values from template
                const fieldTitle = clone.querySelector('.field-title');
                fieldTitle.textContent = templateData.label || templateData.name || 'নতুন ফিল্ড';

                clone.querySelector('.field-label').value = templateData.label || templateData.name || '';
                clone.querySelector('.field-name').value = templateData.name || '';
                clone.querySelector('.field-type-select').value = templateData.type || 'text';
                clone.querySelector('.field-type').value = templateData.type || 'text';

                // Handle options if they exist
                if (templateData.options && Array.isArray(templateData.options)) {
                    const optionsText = clone.querySelector('.field-options-text');
                    if (optionsText) {
                        optionsText.value = templateData.options.join('\n');
                        clone.querySelector('.field-options').style.display = 'block';
                    }
                }

                // Add event listeners to the new field
                addFieldEventListeners(clone, fieldCounter);

                // Add hidden inputs for form submission
                addHiddenInputs(clone, fieldCounter, uniqueId);

                // Append to container
                document.getElementById('formFieldsContainer').appendChild(clone);

                fieldCounter++;
            });
        });

        // Add event listeners to existing fields
        const existingFields = document.querySelectorAll('.field-item:not(#fieldTemplate)');
        existingFields.forEach(function(field, index) {
            addFieldEventListeners(field, index);
        });

        // Function to add event listeners to a field
        function addFieldEventListeners(field, index) {
            // Update field title and slug when label changes
            const labelInput = field.querySelector('.field-label');
            labelInput.addEventListener('input', function() {
                const title = field.querySelector('.field-title');
                title.textContent = this.value || 'নতুন ফিল্ড';

                // Update hidden input for label
                const hiddenLabelInput = field.querySelector('.field-label-input');
                if (hiddenLabelInput) {
                    hiddenLabelInput.value = this.value;
                }

                // Generate slug from label and update name field
                const nameInput = field.querySelector('.field-name');
                const hiddenNameInput = field.querySelector('.field-name-input');
                if (nameInput && hiddenNameInput) {
                    // Generate slug from label (lowercase, replace spaces with underscores, remove special characters)
                    const slug = this.value.toLowerCase()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '_')
                        .replace(/-+/g, '_')
                        .trim();
                    nameInput.value = slug;
                    hiddenNameInput.value = slug;
                }

                // Show/hide options field based on field type
                const fieldTypeSelect = field.querySelector('.field-type-select');
                const optionsRow = field.querySelector('.field-options');
                if (fieldTypeSelect && optionsRow) {
                    const typeValue = fieldTypeSelect.value;
                    if (['select', 'checkbox', 'radio'].includes(typeValue)) {
                        optionsRow.style.display = 'block';
                    } else {
                        optionsRow.style.display = 'none';
                    }
                }
            });

            // Update field type when select changes
            const fieldTypeSelect = field.querySelector('.field-type-select');
            if (fieldTypeSelect) {
                fieldTypeSelect.addEventListener('change', function() {
                    const hiddenInput = field.querySelector('.field-type');
                    if (hiddenInput) {
                        hiddenInput.value = this.value;
                    }

                    // Update hidden input for form submission
                    const typeInput = field.querySelector('.field-type-input');
                    if (typeInput) {
                        typeInput.value = this.value;
                    }

                    // Show/hide options field based on field type
                    const optionsRow = field.querySelector('.field-options');
                    if (optionsRow) {
                        if (['select', 'checkbox', 'radio'].includes(this.value)) {
                            optionsRow.style.display = 'block';
                        } else {
                            optionsRow.style.display = 'none';
                        }
                    }
                });
            }

            // Update hidden inputs when values change
            field.querySelector('.field-required').addEventListener('change', function() {
                const hiddenInput = field.querySelector('.field-required-input');
                if (hiddenInput) {
                    hiddenInput.value = this.checked ? '1' : '0';
                }
            });

            field.querySelector('.field-visible').addEventListener('change', function() {
                const hiddenInput = field.querySelector('.field-visible-input');
                if (hiddenInput) {
                    hiddenInput.value = this.checked ? '1' : '0';
                }
            });

            field.querySelector('.field-editable').addEventListener('change', function() {
                const hiddenInput = field.querySelector('.field-editable-input');
                if (hiddenInput) {
                    hiddenInput.value = this.checked ? '1' : '0';
                }
            });

            // Update options input when options text changes
            const optionsText = field.querySelector('.field-options-text');
            if (optionsText) {
                optionsText.addEventListener('input', function() {
                    const hiddenInput = field.querySelector('.field-options-input');
                    if (hiddenInput) {
                        hiddenInput.value = this.value;
                    }
                });
            }

            // Move up button
            const moveUpBtn = field.querySelector('.move-up');
            if (moveUpBtn) {
                moveUpBtn.addEventListener('click', function() {
                    const previous = field.previousElementSibling;
                    if (previous && previous.classList.contains('field-item') && previous.id !== 'fieldTemplate') {
                        field.parentNode.insertBefore(field, previous);
                        updateFieldIndices();
                    }
                });
            }

            // Move down button
            const moveDownBtn = field.querySelector('.move-down');
            if (moveDownBtn) {
                moveDownBtn.addEventListener('click', function() {
                    const next = field.nextElementSibling;
                    if (next && next.classList.contains('field-item')) {
                        field.parentNode.insertBefore(next, field);
                        updateFieldIndices();
                    }
                });
            }

            // Remove field button
            const removeBtn = field.querySelector('.remove-field');
            if (removeBtn) {
                removeBtn.addEventListener('click', function() {
                    field.remove();
                    updateFieldIndices();
                });
            }
        }

        // Function to add hidden inputs for form submission
        function addHiddenInputs(field, index, uniqueId) {
            // Update the existing hidden inputs with the correct names and values
            const idInput = field.querySelector('input[name*="[id]"]');
            if (idInput) {
                idInput.name = `fields[${index}][id]`;
                idInput.value = uniqueId;
            }

            const labelInput = field.querySelector('input[name*="[label]"]');
            if (labelInput) {
                labelInput.name = `fields[${index}][label]`;
                labelInput.value = field.querySelector('.field-label').value;
            }

            const nameInput = field.querySelector('input[name*="[name]"]');
            if (nameInput) {
                nameInput.name = `fields[${index}][name]`;
                // Use the auto-generated slug from the field-name input
                nameInput.value = field.querySelector('.field-name').value;
            }

            const typeInput = field.querySelector('input[name*="[type]"]');
            if (typeInput) {
                typeInput.name = `fields[${index}][type]`;
                const fieldTypeElem = field.querySelector('.field-type');
                typeInput.value = fieldTypeElem ? fieldTypeElem.value : 'text';
            }

            const requiredInput = field.querySelector('input[name*="[required]"]');
            if (requiredInput) {
                requiredInput.name = `fields[${index}][required]`;
                requiredInput.value = field.querySelector('.field-required').checked ? '1' : '0';
            }

            const visibleInput = field.querySelector('input[name*="[visible]"]');
            if (visibleInput) {
                visibleInput.name = `fields[${index}][visible]`;
                visibleInput.value = field.querySelector('.field-visible').checked ? '1' : '0';
            }

            const editableInput = field.querySelector('input[name*="[editable]"]');
            if (editableInput) {
                editableInput.name = `fields[${index}][editable]`;
                editableInput.value = field.querySelector('.field-editable').checked ? '1' : '0';
            }

            // Update options input if needed
            const optionsInput = field.querySelector('input[name*="[options]"]');
            if (optionsInput) {
                optionsInput.name = `fields[${index}][options]`;
                const optionsText = field.querySelector('.field-options-text');
                optionsInput.value = optionsText ? optionsText.value : '';
            }
        }

        // Function to update field indices after reordering
        function updateFieldIndices() {
            const fields = document.querySelectorAll('.field-item:not(#fieldTemplate)');
            fields.forEach(function(field, index) {
                // Update hidden input names with new indices
                const hiddenInputs = field.querySelectorAll('input[type="hidden"][name*="fields"]');
                hiddenInputs.forEach(function(input) {
                    const name = input.name;
                    const newName = name.replace(/\[(\d+)\]/, '[' + index + ']');
                    input.name = newName;
                });
            });
        }

        // Add template creation functionality
        document.getElementById('saveTemplateBtn').addEventListener('click', function() {
            const form = document.getElementById('createTemplateForm');
            const formData = new FormData(form);

            // Get the URL from the hidden input
            const url = document.getElementById('templateCreateUrl').value;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('টেমপ্লেট সফলভাবে তৈরি করা হয়েছে!');
                    // Close the modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createTemplateModal'));
                    modal.hide();
                    // Reload the page to show the new template
                    location.reload();
                } else {
                    alert('টেমপ্লেট তৈরিতে ত্রুটি হয়েছে।');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('টেমপ্লেট তৈরিতে ত্রুটি হয়েছে।');
            });
        });

        // Handle template type change for options visibility
        document.getElementById('templateType').addEventListener('change', function() {
            const optionsRow = document.getElementById('templateOptionsRow');
            if (['select', 'checkbox', 'radio'].includes(this.value)) {
                optionsRow.style.display = 'block';
            } else {
                optionsRow.style.display = 'none';
            }
        });
    });
</script>
@endpush

@section('styles')
<style>
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1.25rem 1.5rem;
        font-weight: 600;
    }

    .bg-primary {
        background-color: #0d6efd !important;
    }

    .bg-info {
        background-color: #17a2b8 !important;
    }

    .bg-success {
        background-color: #198754 !important;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .card-body {
        padding: 1.5rem;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-info {
        background-color: #17a2b8;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-success {
        background-color: #198754;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-warning {
        background-color: #ffc107;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    .list-group-item {
        border: 1px solid rgba(0, 0, 0, 0.05);
        margin-bottom: 5px;
        border-radius: 8px !important;
        cursor: move;
    }

    .badge {
        font-weight: 500;
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 0.75rem;
        border: 1px solid #e9ecef;
    }

    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .alert {
        border-radius: 8px;
    }

    .table-light th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .table-striped > tbody > tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        border-radius: 0.2rem;
    }

    .text-white .btn-sm {
        color: #fff;
    }

    .text-white .btn-sm:hover {
        color: #fff;
        opacity: 0.9;
    }

    /* Ensure form elements are clickable */
    input, textarea, select, button {
        pointer-events: auto !important;
        position: relative !important;
        z-index: 10 !important;
    }

    /* Remove hover effects that might cause jumping */
    .btn-primary:hover {
        background-color: #0b5ed7;
    }

    .btn-info:hover {
        background-color: #148ea1;
    }

    .btn-success:hover {
        background-color: #157347;
    }

    .btn-warning:hover {
        background-color: #e0a800;
    }

    /* Ensure labels don't block inputs */
    label {
        pointer-events: none;
        font-weight: 500;
    }

    /* Remove transform effects that might cause jumping */
    .list-group-item {
        transition: none;
        transform: none;
    }

    /* Field template styles */
    .field-template-item {
        cursor: grab;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .field-template-item:hover {
        background-color: #f8f9fa;
        border-color: var(--primary-color);
    }

    .field-template-item:active {
        cursor: grabbing;
    }

    .drag-container {
        max-height: 400px;
        overflow-y: auto;
    }

    /* Scrollbar styling */
    .drag-container::-webkit-scrollbar {
        width: 6px;
    }

    .drag-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .drag-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .drag-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Section styling */
    .section {
        border-left: 4px solid #0d6efd;
        margin-bottom: 1.5rem;
    }

    .section h5 {
        font-weight: 600;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }

        .btn {
            padding: 0.5rem 1rem;
        }
    }
</style>
@endsection

<!-- Create Template Modal -->
<div class="modal fade" id="createTemplateModal" tabindex="-1" aria-labelledby="createTemplateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createTemplateModalLabel">নতুন টেমপ্লেট তৈরি করুন</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createTemplateForm">
                    @csrf
                    <input type="hidden" id="templateCreateUrl" value="{{ route('admin.field-templates.create') }}">
                    <div class="mb-3">
                        <label for="templateLabel" class="form-label">ফিল্ড শিরোনাম *</label>
                        <input type="text" class="form-control" id="templateLabel" name="label" required>
                    </div>
                    <div class="mb-3">
                        <label for="templateName" class="form-label">ফিল্ড নাম/স্লাগ *</label>
                        <input type="text" class="form-control" id="templateName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="templateType" class="form-label">ফিল্ড টাইপ</label>
                        <select class="form-select" id="templateType" name="type">
                            <option value="text">টেক্সট</option>
                            <option value="number">সংখ্যা</option>
                            <option value="email">ইমেইল</option>
                            <option value="date">তারিখ</option>
                            <option value="textarea">টেক্সটএরিয়া</option>
                            <option value="select">নির্বাচন</option>
                            <option value="checkbox">চেকবক্স</option>
                            <option value="radio">রেডিও</option>
                            <option value="file">ফাইল</option>
                            <option value="location_division">লোকেশন - বিভাগ</option>
                            <option value="location_district">লোকেশন - জেলা</option>
                            <option value="location_upazila">লোকেশন - উপজেলা</option>
                            <option value="subject">বিষয়</option>
                        </select>
                    </div>
                    <div class="mb-3" id="templateOptionsRow" style="display: none;">
                        <label for="templateOptions" class="form-label">অপশনসমূহ (প্রতি লাইনে একটি করে)</label>
                        <textarea class="form-control" id="templateOptions" name="options" rows="3"></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="templateRequired" name="required">
                        <label class="form-check-label" for="templateRequired">প্রয়োজনীয়</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল করুন</button>
                <button type="button" class="btn btn-primary" id="saveTemplateBtn">সংরক্ষণ করুন</button>
            </div>
        </div>
    </div>
</div>
