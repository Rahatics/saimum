@extends('layouts.app')

@section('title', 'আবেদনপত্র')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">ছাত্র আবেদনপত্র</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('application.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="application_date" class="form-label">আবেদনের তারিখ *</label>
                                    <input type="date" class="form-control" id="application_date" name="application_date" value="{{ old('application_date', date('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="student_photo" class="form-label">ছাত্রের ছবি</label>
                                    <input type="file" class="form-control" id="student_photo" name="student_photo" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="student_name_bn" class="form-label">ছাত্রের নাম (বাংলায়) *</label>
                                    <input type="text" class="form-control" id="student_name_bn" name="student_name_bn" value="{{ old('student_name_bn') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="student_name_en" class="form-label">ছাত্রের নাম (ইংরেজিতে) *</label>
                                    <input type="text" class="form-control" id="student_name_en" name="student_name_en" value="{{ old('student_name_en') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="father_name_bn" class="form-label">পিতার নাম (বাংলায়)</label>
                                    <input type="text" class="form-control" id="father_name_bn" name="father_name_bn" value="{{ old('father_name_bn') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="father_name_en" class="form-label">পিতার নাম (ইংরেজিতে)</label>
                                    <input type="text" class="form-control" id="father_name_en" name="father_name_en" value="{{ old('father_name_en') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="father_occupation" class="form-label">পিতার পেশা</label>
                                    <input type="text" class="form-control" id="father_occupation" name="father_occupation" value="{{ old('father_occupation') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="father_mobile" class="form-label">পিতার মোবাইল নম্বর</label>
                                    <input type="text" class="form-control" id="father_mobile" name="father_mobile" value="{{ old('father_mobile') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mother_name_bn" class="form-label">মাতার নাম (বাংলায়)</label>
                                    <input type="text" class="form-control" id="mother_name_bn" name="mother_name_bn" value="{{ old('mother_name_bn') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mother_name_en" class="form-label">মাতার নাম (ইংরেজিতে)</label>
                                    <input type="text" class="form-control" id="mother_name_en" name="mother_name_en" value="{{ old('mother_name_en') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mother_occupation" class="form-label">মাতার পেশা</label>
                                    <input type="text" class="form-control" id="mother_occupation" name="mother_occupation" value="{{ old('mother_occupation') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mother_mobile" class="form-label">মাতার মোবাইল নম্বর</label>
                                    <input type="text" class="form-control" id="mother_mobile" name="mother_mobile" value="{{ old('mother_mobile') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="current_address_line1" class="form-label">বর্তমান ঠিকানা</label>
                            <input type="text" class="form-control" id="current_address_line1" name="current_address_line1" value="{{ old('current_address_line1') }}" placeholder="গ্রাম/মহল্লা, হাউস নং, রোড নং, পোস্ট অফিস">
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="current_upazila" class="form-label">উপজেলা</label>
                                    <input type="text" class="form-control" id="current_upazila" name="current_upazila" value="{{ old('current_upazila') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="current_district" class="form-label">জেলা</label>
                                    <input type="text" class="form-control" id="current_district" name="current_district" value="{{ old('current_district') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="current_division" class="form-label">বিভাগ</label>
                                    <input type="text" class="form-control" id="current_division" name="current_division" value="{{ old('current_division') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="permanent_address_line1" class="form-label">স্থায়ী ঠিকানা</label>
                            <input type="text" class="form-control" id="permanent_address_line1" name="permanent_address_line1" value="{{ old('permanent_address_line1') }}" placeholder="গ্রাম/মহল্লা, হাউস নং, রোড নং, পোস্ট অফিস">
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="permanent_upazila" class="form-label">উপজেলা</label>
                                    <input type="text" class="form-control" id="permanent_upazila" name="permanent_upazila" value="{{ old('permanent_upazila') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="permanent_district" class="form-label">জেলা</label>
                                    <input type="text" class="form-control" id="permanent_district" name="permanent_district" value="{{ old('permanent_district') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="permanent_division" class="form-label">বিভাগ</label>
                                    <input type="text" class="form-control" id="permanent_division" name="permanent_division" value="{{ old('permanent_division') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_of_birth" class="form-label">জন্ম তারিখ</label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="religion" class="form-label">ধর্ম</label>
                                    <input type="text" class="form-control" id="religion" name="religion" value="{{ old('religion') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gender" class="form-label">লিঙ্গ</label>
                                    <select class="form-select" id="gender" name="gender">
                                        <option value="">নির্বাচন করুন</option>
                                        <option value="ছেলে" {{ old('gender') == 'ছেলে' ? 'selected' : '' }}>ছেলে</option>
                                        <option value="মেয়ে" {{ old('gender') == 'মেয়ে' ? 'selected' : '' }}>মেয়ে</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nationality" class="form-label">জাতীয়তা</label>
                                    <input type="text" class="form-control" id="nationality" name="nationality" value="{{ old('nationality', 'বাংলাদেশী') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="blood_group" class="form-label">রক্তের গ্রুপ</label>
                                    <input type="text" class="form-control" id="blood_group" name="blood_group" value="{{ old('blood_group') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="national_id_birth_reg_no" class="form-label">জাতীয় পরিচয়পত্র/জন্ম নিবন্ধন নং</label>
                                    <input type="text" class="form-control" id="national_id_birth_reg_no" name="national_id_birth_reg_no" value="{{ old('national_id_birth_reg_no') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="educational_institution" class="form-label">শিক্ষা প্রতিষ্ঠানের নাম</label>
                                    <input type="text" class="form-control" id="educational_institution" name="educational_institution" value="{{ old('educational_institution') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="class_year" class="form-label">শ্রেণি/বর্ষ</label>
                                    <input type="text" class="form-control" id="class_year" name="class_year" value="{{ old('class_year') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="roll" class="form-label">রোল নং</label>
                                    <input type="text" class="form-control" id="roll" name="roll" value="{{ old('roll') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="department_subject" class="form-label">বিভাগ/বিষয়</label>
                                    <input type="text" class="form-control" id="department_subject" name="department_subject" value="{{ old('department_subject') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mobile_offline" class="form-label">অফলাইন মোবাইল নম্বর</label>
                                    <input type="text" class="form-control" id="mobile_offline" name="mobile_offline" value="{{ old('mobile_offline') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="mobile_online" class="form-label">অনলাইন মোবাইল নম্বর</label>
                                    <input type="text" class="form-control" id="mobile_online" name="mobile_online" value="{{ old('mobile_online') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">ই-মেইল</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="facebook_id" class="form-label">ফেসবুক আইডি</label>
                                    <input type="text" class="form-control" id="facebook_id" name="facebook_id" value="{{ old('facebook_id') }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">আবেদন জমা দিন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
