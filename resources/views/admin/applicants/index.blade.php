@extends('layouts.admin')

@section('title', 'আবেদনসমূহ')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">আবেদনসমূহ</h4>
                </div>
                <div class="card-body">
                    @if($applicants->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>নাম</th>
                                        <th>ফোন</th>
                                        <th>ইমেইল</th>
                                        <th>আবেদনের তারিখ</th>
                                        <th>ক্রিয়াকলাপ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applicants as $applicant)
                                        <tr>
                                            <td>{{ $applicant->name_bn ?? $applicant->name }}</td>
                                            <td>{{ $applicant->mobile_online ?? $applicant->mobile_offline }}</td>
                                            <td>{{ $applicant->email }}</td>
                                            <td>{{ $applicant->application_date ? date('d/m/Y', strtotime($applicant->application_date)) : '' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.applicants.show', $applicant->id) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> দেখুন
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center">
                            <p>এখনও কোন আবেদন নেই।</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
