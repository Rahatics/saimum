@extends('layouts.admin')

@section('title', 'ফর্ম দেখুন')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">ফর্ম দেখুন: {{ $form->name }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>নাম:</th>
                                    <td>{{ $form->name }}</td>
                                </tr>
                                <tr>
                                    <th>বর্ণনা:</th>
                                    <td>{{ $form->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>অবস্থা:</th>
                                    <td>
                                        @if($form->is_active)
                                            <span class="badge bg-success">সক্রিয়</span>
                                        @else
                                            <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th>রেজিস্ট্রেশন প্রিফিক্স:</th>
                                    <td>{{ $form->registration_prefix ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>রেজিস্ট্রেশন শুরু নম্বর:</th>
                                    <td>{{ $form->registration_start ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>রেজিস্ট্রেশন শেষ নম্বর:</th>
                                    <td>{{ $form->registration_end ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>ফর্ম ফি:</th>
                                    <td>{{ $form->form_fee ?? 0 }} টাকা</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <h5 class="mt-4">ফর্ম ফিল্ডসমূহ</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>নাম</th>
                                    <th>লেবেল</th>
                                    <th>টাইপ</th>
                                    <th>প্রয়োজনীয়</th>
                                    <th>দৃশ্যমান</th>
                                    <th>সম্পাদনাযোগ্য</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($form->fields as $field)
                                    <tr>
                                        <td>{{ $field->name }}</td>
                                        <td>{{ $field->label }}</td>
                                        <td>{{ App\Models\FormField::getTypeLabel($field->type) }}</td>
                                        <td>
                                            @if($field->required)
                                                <span class="badge bg-success">হ্যাঁ</span>
                                            @else
                                                <span class="badge bg-secondary">না</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($field->visible)
                                                <span class="badge bg-success">হ্যাঁ</span>
                                            @else
                                                <span class="badge bg-secondary">না</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($field->editable)
                                                <span class="badge bg-success">হ্যাঁ</span>
                                            @else
                                                <span class="badge bg-secondary">না</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">কোন ফিল্ড পাওয়া যায়নি</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> ফিরে যান
                        </a>
                        <div>
                            <a href="{{ route('admin.forms.edit', $form) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> সম্পাদনা
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
