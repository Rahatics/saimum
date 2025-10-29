@extends('layouts.admin')

@section('title', 'Regular Student Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Regular Student Details</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.regular-students.edit', $regularStudent->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('admin.regular-students.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Basic Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Name (Bangla):</th>
                                    <td>{{ $regularStudent->name_bn }}</td>
                                </tr>
                                <tr>
                                    <th>Name (English):</th>
                                    <td>{{ $regularStudent->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $regularStudent->email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Role:</th>
                                    <td>
                                        <span class="badge bg-success">Regular Student</span>
                                    </td>
                                </tr>
                            </table>

                            <h5>Student Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Student ID:</th>
                                    <td>{{ $regularStudent->student_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Subjects:</th>
                                    <td>{{ $regularStudent->student_subjects ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Department:</th>
                                    <td>{{ $regularStudent->student_department ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5>Contact Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Mobile (Offline):</th>
                                    <td>{{ $regularStudent->mobile_offline ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Mobile (Online):</th>
                                    <td>{{ $regularStudent->mobile_online ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Facebook ID:</th>
                                    <td>{{ $regularStudent->facebook_id ?? 'N/A' }}</td>
                                </tr>
                            </table>

                            <h5>Address</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Current Address:</th>
                                    <td>
                                        {{ $regularStudent->current_village ?? '' }}
                                        {{ $regularStudent->current_house_no ? ', House: ' . $regularStudent->current_house_no : '' }}
                                        {{ $regularStudent->current_road_no ? ', Road: ' . $regularStudent->current_road_no : '' }}
                                        {{ $regularStudent->current_post_office ? ', ' . $regularStudent->current_post_office : '' }}
                                        {{ $regularStudent->current_upazila ? ', ' . $regularStudent->current_upazila : '' }}
                                        {{ $regularStudent->current_district ? ', ' . $regularStudent->current_district : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Permanent Address:</th>
                                    <td>
                                        {{ $regularStudent->permanent_village ?? '' }}
                                        {{ $regularStudent->permanent_house_no ? ', House: ' . $regularStudent->permanent_house_no : '' }}
                                        {{ $regularStudent->permanent_road ? ', Road: ' . $regularStudent->permanent_road : '' }}
                                        {{ $regularStudent->permanent_post_office ? ', ' . $regularStudent->permanent_post_office : '' }}
                                        {{ $regularStudent->permanent_upazila ? ', ' . $regularStudent->permanent_upazila : '' }}
                                        {{ $regularStudent->permanent_district ? ', ' . $regularStudent->permanent_district : '' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
