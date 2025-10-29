@extends('layouts.admin')

@section('page-title')
সদস্য সম্পাদনা
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">সদস্য সম্পাদনা</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Application Information -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>প্রাথমিক তথ্য</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="application_date" class="form-label">আবেদনের তারিখ</label>
                                <input type="date" class="form-control" id="application_date" name="application_date" value="{{ old('application_date', $user->application_date) }}">
                            </div>
                            <div class="mb-3">
                                <label for="student_photo" class="form-label">ছবি (URL)</label>
                                <input type="text" class="form-control" id="student_photo" name="student_photo" value="{{ old('student_photo', $user->student_photo) }}" placeholder="ছবির URL লিখুন">
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">নাম (ইংরেজি)</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="name_bn" class="form-label">নাম (বাংলা)</label>
                                <input type="text" class="form-control" id="name_bn" name="name_bn" value="{{ old('name_bn', $user->name_bn) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">ইমেইল</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="student_role" class="form-label">ভূমিকা</label>
                                <select class="form-control" id="student_role" name="student_role">
                                    <option value="">ভূমিকা নির্বাচন করুন</option>
                                    <option value="admin" {{ old('student_role', $user->student_role) == 'admin' ? 'selected' : '' }}>অ্যাডমিন</option>
                                    <option value="teacher" {{ old('student_role', $user->student_role) == 'teacher' ? 'selected' : '' }}>শিক্ষক</option>
                                    <option value="workshop participant" {{ old('student_role', $user->student_role) == 'workshop participant' ? 'selected' : '' }}>ওয়ার্কশপ অংশগ্রহণকারী</option>
                                    <option value="regular member" {{ old('student_role', $user->student_role) == 'regular member' ? 'selected' : '' }}>নিয়মিত সদস্য</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="father_name_en" class="form-label">পিতার নাম (ইংরেজি)</label>
                                <input type="text" class="form-control" id="father_name_en" name="father_name_en" value="{{ old('father_name_en', $user->father_name_en) }}">
                            </div>
                            <div class="mb-3">
                                <label for="father_name_bn" class="form-label">পিতার নাম (বাংলা)</label>
                                <input type="text" class="form-control" id="father_name_bn" name="father_name_bn" value="{{ old('father_name_bn', $user->father_name_bn) }}">
                            </div>
                            <div class="mb-3">
                                <label for="father_occupation" class="form-label">পিতার পেশা</label>
                                <input type="text" class="form-control" id="father_occupation" name="father_occupation" value="{{ old('father_occupation', $user->father_occupation) }}">
                            </div>
                            <div class="mb-3">
                                <label for="father_mobile" class="form-label">পিতার মোবাইল</label>
                                <input type="text" class="form-control" id="father_mobile" name="father_mobile" value="{{ old('father_mobile', $user->father_mobile) }}">
                            </div>
                            <div class="mb-3">
                                <label for="mother_name_en" class="form-label">মাতার নাম (ইংরেজি)</label>
                                <input type="text" class="form-control" id="mother_name_en" name="mother_name_en" value="{{ old('mother_name_en', $user->mother_name_en) }}">
                            </div>
                            <div class="mb-3">
                                <label for="mother_name_bn" class="form-label">মাতার নাম (বাংলা)</label>
                                <input type="text" class="form-control" id="mother_name_bn" name="mother_name_bn" value="{{ old('mother_name_bn', $user->mother_name_bn) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Family Information -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mother_occupation" class="form-label">মাতার পেশা</label>
                                <input type="text" class="form-control" id="mother_occupation" name="mother_occupation" value="{{ old('mother_occupation', $user->mother_occupation) }}">
                            </div>
                            <div class="mb-3">
                                <label for="mother_mobile" class="form-label">মাতার মোবাইল</label>
                                <input type="text" class="form-control" id="mother_mobile" name="mother_mobile" value="{{ old('mother_mobile', $user->mother_mobile) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Workshop and Student Information -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>কর্মশালা সংক্রান্ত ও শিক্ষার্থীর তথ্য</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="workshop_completion_date" class="form-label">কর্মশালায় উত্তীর্ণের তারিখ</label>
                                <input type="date" class="form-control" id="workshop_completion_date" name="workshop_completion_date" value="{{ old('workshop_completion_date', $user->workshop_completion_date) }}">
                            </div>
                            <div class="mb-3">
                                <label for="workshop_completion_subject" class="form-label">কর্মশালায় উত্তীর্ণের বিষয়</label>
                                <input type="text" class="form-control" id="workshop_completion_subject" name="workshop_completion_subject" value="{{ old('workshop_completion_subject', $user->workshop_completion_subject) }}">
                            </div>
                            <div class="mb-3">
                                <label for="workshop_registration_no" class="form-label">কর্মশালার রেজিঃ নং</label>
                                <input type="text" class="form-control" id="workshop_registration_no" name="workshop_registration_no" value="{{ old('workshop_registration_no', $user->workshop_registration_no) }}">
                            </div>
                            <div class="mb-3">
                                <label for="student_id" class="form-label">স্টুডেন্ট আইডি নম্বর</label>
                                <input type="text" class="form-control" id="student_id" name="student_id" value="{{ old('student_id', $user->student_id) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="interested_subjects" class="form-label">যে যে বিষয়ে আগ্রহ</label>
                                <textarea class="form-control" id="interested_subjects" name="interested_subjects" rows="3">{{ old('interested_subjects', $user->interested_subjects) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="student_subjects" class="form-label">যে যে বিষয়ের শিক্ষার্থী</label>
                                <textarea class="form-control" id="student_subjects" name="student_subjects" rows="3">{{ old('student_subjects', $user->student_subjects) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="student_department" class="form-label">যে বিভাগের শিক্ষার্থী</label>
                                <input type="text" class="form-control" id="student_department" name="student_department" value="{{ old('student_department', $user->student_department) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Address and Identification -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>ঠিকানা ও পরিচয়</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="national_id_birth_reg_no" class="form-label">জাতীয় পরিচয় পত্র/ জন্ম নিবন্ধন নম্বর</label>
                                <input type="text" class="form-control" id="national_id_birth_reg_no" name="national_id_birth_reg_no" value="{{ old('national_id_birth_reg_no', $user->national_id_birth_reg_no) }}">
                            </div>
                            <h6>বর্তমান ঠিকানা</h6>
                            <div class="mb-3">
                                <label for="current_village" class="form-label">গ্রাম</label>
                                <input type="text" class="form-control" id="current_village" name="current_village" value="{{ old('current_village', $user->current_village) }}">
                            </div>
                            <div class="mb-3">
                                <label for="current_house_no" class="form-label">বাড়ি নং</label>
                                <input type="text" class="form-control" id="current_house_no" name="current_house_no" value="{{ old('current_house_no', $user->current_house_no) }}">
                            </div>
                            <div class="mb-3">
                                <label for="current_road_no" class="form-label">রোড নং</label>
                                <input type="text" class="form-control" id="current_road_no" name="current_road_no" value="{{ old('current_road_no', $user->current_road_no) }}">
                            </div>
                            <div class="mb-3">
                                <label for="current_post_office" class="form-label">পোস্ট অফিস</label>
                                <input type="text" class="form-control" id="current_post_office" name="current_post_office" value="{{ old('current_post_office', $user->current_post_office) }}">
                            </div>
                            <div class="mb-3">
                                <label for="current_upazila" class="form-label">উপজেলা</label>
                                <input type="text" class="form-control" id="current_upazila" name="current_upazila" value="{{ old('current_upazila', $user->current_upazila) }}">
                            </div>
                            <div class="mb-3">
                                <label for="current_district" class="form-label">জেলা</label>
                                <input type="text" class="form-control" id="current_district" name="current_district" value="{{ old('current_district', $user->current_district) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>স্থায়ী ঠিকানা</h6>
                            <div class="mb-3">
                                <label for="permanent_village" class="form-label">গ্রাম</label>
                                <input type="text" class="form-control" id="permanent_village" name="permanent_village" value="{{ old('permanent_village', $user->permanent_village) }}">
                            </div>
                            <div class="mb-3">
                                <label for="permanent_road" class="form-label">রোড</label>
                                <input type="text" class="form-control" id="permanent_road" name="permanent_road" value="{{ old('permanent_road', $user->permanent_road) }}">
                            </div>
                            <div class="mb-3">
                                <label for="permanent_post_office" class="form-label">পোস্ট অফিস</label>
                                <input type="text" class="form-control" id="permanent_post_office" name="permanent_post_office" value="{{ old('permanent_post_office', $user->permanent_post_office) }}">
                            </div>
                            <div class="mb-3">
                                <label for="permanent_upazila" class="form-label">উপজেলা</label>
                                <input type="text" class="form-control" id="permanent_upazila" name="permanent_upazila" value="{{ old('permanent_upazila', $user->permanent_upazila) }}">
                            </div>
                            <div class="mb-3">
                                <label for="permanent_district" class="form-label">জেলা</label>
                                <input type="text" class="form-control" id="permanent_district" name="permanent_district" value="{{ old('permanent_district', $user->permanent_district) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Personal and Educational Information -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>ব্যক্তিগত ও শিক্ষাগত তথ্য</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_of_birth" class="form-label">জন্ম তারিখ</label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth) }}">
                            </div>
                            <div class="mb-3">
                                <label for="religion" class="form-label">ধর্ম</label>
                                <input type="text" class="form-control" id="religion" name="religion" value="{{ old('religion', $user->religion) }}">
                            </div>
                            <div class="mb-3">
                                <label for="gender" class="form-label">লিঙ্গ</label>
                                <select class="form-control" id="gender" name="gender">
                                    <option value="">লিঙ্গ নির্বাচন করুন</option>
                                    <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>পুরুষ</option>
                                    <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>মহিলা</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="nationality" class="form-label">জাতীয়তা</label>
                                <input type="text" class="form-control" id="nationality" name="nationality" value="{{ old('nationality', $user->nationality) }}">
                            </div>
                            <div class="mb-3">
                                <label for="blood_group" class="form-label">রক্তের গ্রুপ</label>
                                <input type="text" class="form-control" id="blood_group" name="blood_group" value="{{ old('blood_group', $user->blood_group) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="educational_institution" class="form-label">শিক্ষা প্রতিষ্ঠান</label>
                                <input type="text" class="form-control" id="educational_institution" name="educational_institution" value="{{ old('educational_institution', $user->educational_institution) }}">
                            </div>
                            <div class="mb-3">
                                <label for="class_year" class="form-label">শ্রেণি/বর্ষ</label>
                                <input type="text" class="form-control" id="class_year" name="class_year" value="{{ old('class_year', $user->class_year) }}">
                            </div>
                            <div class="mb-3">
                                <label for="roll" class="form-label">রোল</label>
                                <input type="text" class="form-control" id="roll" name="roll" value="{{ old('roll', $user->roll) }}">
                            </div>
                            <div class="mb-3">
                                <label for="department_subject" class="form-label">বিভাগ/বিষয়</label>
                                <input type="text" class="form-control" id="department_subject" name="department_subject" value="{{ old('department_subject', $user->department_subject) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>যোগাযোগ</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="mobile_offline" class="form-label">মোবাইল (অফলাইন)</label>
                                <input type="text" class="form-control" id="mobile_offline" name="mobile_offline" value="{{ old('mobile_offline', $user->mobile_offline) }}">
                            </div>
                            <div class="mb-3">
                                <label for="mobile_online" class="form-label">মোবাইল (অনলাইন)</label>
                                <input type="text" class="form-control" id="mobile_online" name="mobile_online" value="{{ old('mobile_online', $user->mobile_online) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="facebook_id" class="form-label">ফেসবুক আইডি</label>
                                <input type="text" class="form-control" id="facebook_id" name="facebook_id" value="{{ old('facebook_id', $user->facebook_id) }}">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">সদস্য আপডেট</button>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">বাতিল</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
