@extends('layouts.admin')

@section('title', 'নতুন ফর্ম তৈরি')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">নতুন ফর্ম তৈরি</h4>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.forms.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">ফর্মের নাম *</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="is_active" class="form-label">অবস্থা</label>
                                    <select class="form-select" id="is_active" name="is_active">
                                        <option value="1" {{ old('is_active', 1) ? 'selected' : '' }}>সক্রিয়</option>
                                        <option value="0" {{ old('is_active', 1) ? '' : 'selected' }}>নিষ্ক্রিয়</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">বর্ণনা</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="registration_prefix" class="form-label">রেজিস্ট্রেশন প্রিফিক্স</label>
                                    <input type="text" class="form-control" id="registration_prefix" name="registration_prefix" value="{{ old('registration_prefix') }}" maxlength="10">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="registration_start" class="form-label">রেজিস্ট্রেশন শুরু নম্বর</label>
                                    <input type="number" class="form-control" id="registration_start" name="registration_start" value="{{ old('registration_start') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="registration_end" class="form-label">রেজিস্ট্রেশন শেষ নম্বর</label>
                                    <input type="number" class="form-control" id="registration_end" name="registration_end" value="{{ old('registration_end') }}">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="form_fee" class="form-label">ফর্ম ফি (টাকা)</label>
                            <input type="number" class="form-control" id="form_fee" name="form_fee" value="{{ old('form_fee', 0) }}" step="0.01" min="0">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> ফিরে যান
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> সংরক্ষণ করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
