@extends('layouts.admin')

@section('page-title')
সদস্য বিস্তারিত
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">সদস্য বিস্তারিত</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>আইডি:</strong> {{ $user->id }}</p>
                        <p><strong>নাম (ইংরেজি):</strong> {{ $user->name }}</p>
                        <p><strong>নাম (বাংলা):</strong> {{ $user->name_bn }}</p>
                        <p><strong>ইমেইল:</strong> {{ $user->email }}</p>
                        <p><strong>ভূমিকা:</strong>
                            @if($user->student_role === 'admin')
                                <span class="badge bg-danger">অ্যাডমিন</span>
                            @elseif($user->student_role === 'teacher')
                                <span class="badge bg-info">শিক্ষক</span>
                            @elseif($user->student_role === 'workshop participant')
                                <span class="badge bg-warning">ওয়ার্কশপ অংশগ্রহণকারী</span>
                            @elseif($user->student_role === 'regular member')
                                <span class="badge bg-success">নিয়মিত সদস্য</span>
                            @else
                                <span class="badge bg-secondary">{{ $user->student_role ?? 'প্রযোজ্য নয়' }}</span>
                            @endif
                        </p>
                        <p><strong>যোগদানের তারিখ:</strong> {{ $user->created_at->format('Y-m-d H:i:s') }}</p>
                        <p><strong>শেষ আপডেট:</strong> {{ $user->updated_at->format('Y-m-d H:i:s') }}</p>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>প্রাথমিক তথ্য</h6>
                        <p><strong>আবেদনের তারিখ:</strong> {{ $user->application_date }}</p>
                        @if($user->student_photo)
                            <p><strong>ছবি:</strong> <img src="{{ $user->student_photo }}" alt="Student Photo" class="img-thumbnail" style="max-width: 150px;"></p>
                        @endif
                        <p><strong>পিতার নাম (ইংরেজি):</strong> {{ $user->father_name_en }}</p>
                        <p><strong>পিতার নাম (বাংলা):</strong> {{ $user->father_name_bn }}</p>
                        <p><strong>পিতার পেশা:</strong> {{ $user->father_occupation }}</p>
                        <p><strong>পিতার মোবাইল:</strong> {{ $user->father_mobile }}</p>
                        <p><strong>মাতার নাম (ইংরেজি):</strong> {{ $user->mother_name_en }}</p>
                        <p><strong>মাতার নাম (বাংলা):</strong> {{ $user->mother_name_bn }}</p>
                        <p><strong>মাতার পেশা:</strong> {{ $user->mother_occupation }}</p>
                        <p><strong>মাতার মোবাইল:</strong> {{ $user->mother_mobile }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>কর্মশালা সংক্রান্ত ও শিক্ষার্থীর তথ্য</h6>
                        <p><strong>কর্মশালায় উত্তীর্ণের তারিখ:</strong> {{ $user->workshop_completion_date }}</p>
                        <p><strong>কর্মশালায় উত্তীর্ণের বিষয়:</strong> {{ $user->workshop_completion_subject }}</p>
                        <p><strong>কর্মশালার রেজিঃ নং:</strong> {{ $user->workshop_registration_no }}</p>
                        <p><strong>স্টুডেন্ট আইডি নম্বর:</strong> {{ $user->student_id }}</p>
                        <p><strong>যে যে বিষয়ে আগ্রহ:</strong> {{ $user->interested_subjects }}</p>
                        <p><strong>যে যে বিষয়ের শিক্ষার্থী:</strong> {{ $user->student_subjects }}</p>
                        <p><strong>যে বিভাগের শিক্ষার্থী:</strong> {{ $user->student_department }}</p>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>ঠিকানা ও পরিচয়</h6>
                        <p><strong>জাতীয় পরিচয় পত্র/ জন্ম নিবন্ধন নম্বর:</strong> {{ $user->national_id_birth_reg_no }}</p>
                        <h6>বর্তমান ঠিকানা</h6>
                        <p><strong>গ্রাম:</strong> {{ $user->current_village }}</p>
                        <p><strong>বাড়ি নং:</strong> {{ $user->current_house_no }}</p>
                        <p><strong>রোড নং:</strong> {{ $user->current_road_no }}</p>
                        <p><strong>পোস্ট অফিস:</strong> {{ $user->current_post_office }}</p>
                        <p><strong>উপজেলা:</strong> {{ $user->current_upazila }}</p>
                        <p><strong>জেলা:</strong> {{ $user->current_district }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>স্থায়ী ঠিকানা</h6>
                        <p><strong>গ্রাম:</strong> {{ $user->permanent_village }}</p>
                        <p><strong>রোড:</strong> {{ $user->permanent_road }}</p>
                        <p><strong>পোস্ট অফিস:</strong> {{ $user->permanent_post_office }}</p>
                        <p><strong>উপজেলা:</strong> {{ $user->permanent_upazila }}</p>
                        <p><strong>জেলা:</strong> {{ $user->permanent_district }}</p>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>ব্যক্তিগত ও শিক্ষাগত তথ্য</h6>
                        <p><strong>জন্ম তারিখ:</strong> {{ $user->date_of_birth }}</p>
                        <p><strong>ধর্ম:</strong> {{ $user->religion }}</p>
                        <p><strong>লিঙ্গ:</strong> {{ $user->gender }}</p>
                        <p><strong>জাতীয়তা:</strong> {{ $user->nationality }}</p>
                        <p><strong>রক্তের গ্রুপ:</strong> {{ $user->blood_group }}</p>
                        <p><strong>শিক্ষা প্রতিষ্ঠান:</strong> {{ $user->educational_institution }}</p>
                        <p><strong>শ্রেণি/বর্ষ:</strong> {{ $user->class_year }}</p>
                        <p><strong>রোল:</strong> {{ $user->roll }}</p>
                        <p><strong>বিভাগ/বিষয়:</strong> {{ $user->department_subject }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>যোগাযোগ তথ্য</h6>
                        <p><strong>মোবাইল (অফলাইন):</strong> {{ $user->mobile_offline }}</p>
                        <p><strong>মোবাইল (অনলাইন):</strong> {{ $user->mobile_online }}</p>
                        <p><strong>ফেসবুক আইডি:</strong> {{ $user->facebook_id }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">সদস্য সম্পাদনা</a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">সদস্যদের তালিকায় ফিরে যান</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
