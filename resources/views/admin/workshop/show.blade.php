@extends('layouts.admin')

@section('title', 'Workshop Student Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Workshop Student Details</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.workshop.edit', $workshopStudent->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('admin.workshop.convertToRegular', $workshopStudent->id) }}"
                           class="btn btn-success"
                           onclick="return confirm('Are you sure you want to convert this workshop student to a regular student?')">
                            <i class="fas fa-graduation-cap me-2"></i>Convert to Regular Student
                        </a>
                        <a href="{{ route('admin.workshop.index') }}" class="btn btn-secondary">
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
                                    <td>{{ $workshopStudent->name_bn }}</td>
                                </tr>
                                <tr>
                                    <th>Name (English):</th>
                                    <td>{{ $workshopStudent->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>{{ $workshopStudent->email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Role:</th>
                                    <td>
                                        <span class="badge bg-warning">Workshop Student</span>
                                    </td>
                                </tr>
                            </table>

                            <h5>Workshop Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Completion Date:</th>
                                    <td>{{ $workshopStudent->workshop_completion_date ? $workshopStudent->workshop_completion_date->format('d/m/Y') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Completion Subject:</th>
                                    <td>{{ $workshopStudent->workshop_completion_subject ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Registration Number:</th>
                                    <td>{{ $workshopStudent->workshop_registration_no ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5>Contact Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Mobile (Offline):</th>
                                    <td>{{ $workshopStudent->mobile_offline ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Mobile (Online):</th>
                                    <td>{{ $workshopStudent->mobile_online ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Facebook ID:</th>
                                    <td>{{ $workshopStudent->facebook_id ?? 'N/A' }}</td>
                                </tr>
                            </table>

                            <h5>Address</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Current Address:</th>
                                    <td>
                                        {{ $workshopStudent->current_village ?? '' }}
                                        {{ $workshopStudent->current_house_no ? ', House: ' . $workshopStudent->current_house_no : '' }}
                                        {{ $workshopStudent->current_road_no ? ', Road: ' . $workshopStudent->current_road_no : '' }}
                                        {{ $workshopStudent->current_post_office ? ', ' . $workshopStudent->current_post_office : '' }}
                                        {{ $workshopStudent->current_upazila ? ', ' . $workshopStudent->current_upazila : '' }}
                                        {{ $workshopStudent->current_district ? ', ' . $workshopStudent->current_district : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Permanent Address:</th>
                                    <td>
                                        {{ $workshopStudent->permanent_village ?? '' }}
                                        {{ $workshopStudent->permanent_house_no ? ', House: ' . $workshopStudent->permanent_house_no : '' }}
                                        {{ $workshopStudent->permanent_road ? ', Road: ' . $workshopStudent->permanent_road : '' }}
                                        {{ $workshopStudent->permanent_post_office ? ', ' . $workshopStudent->permanent_post_office : '' }}
                                        {{ $workshopStudent->permanent_upazila ? ', ' . $workshopStudent->permanent_upazila : '' }}
                                        {{ $workshopStudent->permanent_district ? ', ' . $workshopStudent->permanent_district : '' }}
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
