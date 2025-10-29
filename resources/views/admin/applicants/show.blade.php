@extends('layouts.admin')

@section('title', 'আবেদন বিস্তারিত')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">আবেদন বিস্তারিত</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($applicant->student_photo)
                                <img src="{{ asset('storage/' . $applicant->student_photo) }}" alt="Applicant Photo" class="img-fluid rounded">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-user fa-3x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h5>ব্যক্তিগত তথ্য</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">নাম (বাংলায়)</th>
                                    <td>{{ $applicant->name_bn }}</td>
                                </tr>
                                <tr>
                                    <th>নাম (ইংরেজিতে)</th>
                                    <td>{{ $applicant->name }}</td>
                                </tr>
                                <tr>
                                    <th>জন্ম তারিখ</th>
                                    <td>{{ $applicant->date_of_birth ? date('d/m/Y', strtotime($applicant->date_of_birth)) : '' }}</td>
                                </tr>
                                <tr>
                                    <th>ধর্ম</th>
                                    <td>{{ $applicant->religion }}</td>
                                </tr>
                                <tr>
                                    <th>লিঙ্গ</th>
                                    <td>{{ $applicant->gender }}</td>
                                </tr>
                                <tr>
                                    <th>জাতীয়তা</th>
                                    <td>{{ $applicant->nationality }}</td>
                                </tr>
                                <tr>
                                    <th>রক্তের গ্রুপ</th>
                                    <td>{{ $applicant->blood_group }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>পিতার তথ্য</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">নাম (বাংলায়)</th>
                                    <td>{{ $applicant->father_name_bn }}</td>
                                </tr>
                                <tr>
                                    <th>নাম (ইংরেজিতে)</th>
                                    <td>{{ $applicant->father_name_en }}</td>
                                </tr>
                                <tr>
                                    <th>পেশা</th>
                                    <td>{{ $applicant->father_occupation }}</td>
                                </tr>
                                <tr>
                                    <th>মোবাইল</th>
                                    <td>{{ $applicant->father_mobile }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>মাতার তথ্য</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">নাম (বাংলায়)</th>
                                    <td>{{ $applicant->mother_name_bn }}</td>
                                </tr>
                                <tr>
                                    <th>নাম (ইংরেজিতে)</th>
                                    <td>{{ $applicant->mother_name_en }}</td>
                                </tr>
                                <tr>
                                    <th>পেশা</th>
                                    <td>{{ $applicant->mother_occupation }}</td>
                                </tr>
                                <tr>
                                    <th>মোবাইল</th>
                                    <td>{{ $applicant->mother_mobile }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>বর্তমান ঠিকানা</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">গ্রাম/মহল্লা</th>
                                    <td>{{ $applicant->current_village }}</td>
                                </tr>
                                <tr>
                                    <th>বাড়ি নং</th>
                                    <td>{{ $applicant->current_house_no }}</td>
                                </tr>
                                <tr>
                                    <th>সড়ক নং</th>
                                    <td>{{ $applicant->current_road_no }}</td>
                                </tr>
                                <tr>
                                    <th>ডাকঘর</th>
                                    <td>{{ $applicant->current_post_office }}</td>
                                </tr>
                                <tr>
                                    <th>উপজেলা</th>
                                    <td>{{ $applicant->current_upazila }}</td>
                                </tr>
                                <tr>
                                    <th>জেলা</th>
                                    <td>{{ $applicant->current_district }}</td>
                                </tr>
                                <tr>
                                    <th>বিভাগ</th>
                                    <td>{{ $applicant->current_division }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>স্থায়ী ঠিকানা</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">গ্রাম/মহল্লা</th>
                                    <td>{{ $applicant->permanent_village }}</td>
                                </tr>
                                <tr>
                                    <th>বাড়ি নং</th>
                                    <td>{{ $applicant->permanent_house_no }}</td>
                                </tr>
                                <tr>
                                    <th>সড়ক নং</th>
                                    <td>{{ $applicant->permanent_road }}</td>
                                </tr>
                                <tr>
                                    <th>ডাকঘর</th>
                                    <td>{{ $applicant->permanent_post_office }}</td>
                                </tr>
                                <tr>
                                    <th>উপজেলা</th>
                                    <td>{{ $applicant->permanent_upazila }}</td>
                                </tr>
                                <tr>
                                    <th>জেলা</th>
                                    <td>{{ $applicant->permanent_district }}</td>
                                </tr>
                                <tr>
                                    <th>বিভাগ</th>
                                    <td>{{ $applicant->permanent_division }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>শিক্ষাগত যোগ্যতা</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">শিক্ষা প্রতিষ্ঠান</th>
                                    <td>{{ $applicant->educational_institution }}</td>
                                </tr>
                                <tr>
                                    <th>শ্রেণি/বর্ষ</th>
                                    <td>{{ $applicant->class_year }}</td>
                                </tr>
                                <tr>
                                    <th>রোল</th>
                                    <td>{{ $applicant->roll }}</td>
                                </tr>
                                <tr>
                                    <th>বিভাগ/বিষয়</th>
                                    <td>{{ $applicant->department_subject }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>যোগাযোগের তথ্য</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">অফলাইন মোবাইল</th>
                                    <td>{{ $applicant->mobile_offline }}</td>
                                </tr>
                                <tr>
                                    <th>অনলাইন মোবাইল</th>
                                    <td>{{ $applicant->mobile_online }}</td>
                                </tr>
                                <tr>
                                    <th>ই-মেইল</th>
                                    <td>{{ $applicant->email }}</td>
                                </tr>
                                <tr>
                                    <th>ফেসবুক আইডি</th>
                                    <td>{{ $applicant->facebook_id }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>অন্যান্য তথ্য</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">আবেদনের তারিখ</th>
                                    <td>{{ $applicant->application_date ? date('d/m/Y', strtotime($applicant->application_date)) : '' }}</td>
                                </tr>
                                <tr>
                                    <th>জাতীয় পরিচয় পত্র/ জন্ম নিবন্ধন নম্বর</th>
                                    <td>{{ $applicant->national_id_birth_reg_no }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.applicants.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> ফিরে যান
                        </a>
                        <div>
                            <a href="#" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i> ওয়ার্কশপ ছাত্রে রূপান্তর
                            </a>
                            <a href="#" class="btn btn-success">
                                <i class="fas fa-check"></i> নিয়মিত ছাত্রে রূপান্তর
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
