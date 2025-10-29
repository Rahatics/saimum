@extends('layouts.admin')

@section('title', 'ফিল্ড সম্পাদনা')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">ফিল্ড সম্পাদনা: {{ $field->label }}</h4>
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

                    <form action="{{ route('admin.forms.fields.update', [$form, $field]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">ফিল্ডের নাম *</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $field->name) }}" required>
                                    <div class="form-text">ফিল্ডের নাম ইংরেজিতে লিখুন (যেমন: student_name_bn)</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="label" class="form-label">ফিল্ডের লেবেল *</label>
                                    <input type="text" class="form-control" id="label" name="label" value="{{ old('label', $field->label) }}" required>
                                    <div class="form-text">ফিল্ডের লেবেল বাংলায় লিখুন (যেমন: ছাত্রের নাম (বাংলায়))</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">ফিল্ডের টাইপ *</label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="">নির্বাচন করুন</option>
                                        <option value="text" {{ old('type', $field->type) == 'text' ? 'selected' : '' }}>টেক্সট</option>
                                        <option value="email" {{ old('type', $field->type) == 'email' ? 'selected' : '' }}>ইমেইল</option>
                                        <option value="number" {{ old('type', $field->type) == 'number' ? 'selected' : '' }}>সংখ্যা</option>
                                        <option value="date" {{ old('type', $field->type) == 'date' ? 'selected' : '' }}>তারিখ</option>
                                        <option value="textarea" {{ old('type', $field->type) == 'textarea' ? 'selected' : '' }}>টেক্সটএরিয়া</option>
                                        <option value="select" {{ old('type', $field->type) == 'select' ? 'selected' : '' }}>নির্বাচন</option>
                                        <option value="checkbox" {{ old('type', $field->type) == 'checkbox' ? 'selected' : '' }}>চেকবক্স</option>
                                        <option value="radio" {{ old('type', $field->type) == 'radio' ? 'selected' : '' }}>রেডিও</option>
                                        <option value="file" {{ old('type', $field->type) == 'file' ? 'selected' : '' }}>ফাইল</option>
                                        <option value="location_division" {{ old('type', $field->type) == 'location_division' ? 'selected' : '' }}>লোকেশন - বিভাগ</option>
                                        <option value="location_district" {{ old('type', $field->type) == 'location_district' ? 'selected' : '' }}>লোকেশন - জেলা</option>
                                        <option value="location_upazila" {{ old('type', $field->type) == 'location_upazila' ? 'selected' : '' }}>লোকেশন - উপজেলা</option>
                                        <option value="subject" {{ old('type', $field->type) == 'subject' ? 'selected' : '' }}>বিষয়</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">ক্রম *</label>
                                    <input type="number" class="form-control" id="sort_order" name="sort_order" value="{{ old('sort_order', $field->sort_order) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="options" class="form-label">অপশনসমূহ</label>
                            <input type="text" class="form-control" id="options" name="options" value="{{ old('options', $field->options ? implode(',', json_decode($field->options)) : '') }}">
                            <div class="form-text">নির্বাচন, চেকবক্স বা রেডিও টাইপের জন্য অপশনসমূহ কমা দিয়ে আলাদা করে লিখুন (যেমন: ছেলে,মেয়ে)</div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="required" name="required" value="1" {{ old('required', $field->required) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="required">প্রয়োজনীয়</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="visible" name="visible" value="1" {{ old('visible', $field->visible) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="visible">দৃশ্যমান</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="editable" name="editable" value="1" {{ old('editable', $field->editable) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="editable">সম্পাদনাযোগ্য</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.forms.edit', $form) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> ফিরে যান
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> আপডেট করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
