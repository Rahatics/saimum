@extends('layouts.admin')

@section('page-title')
বিষয় সম্পাদনা - {{ $subject->name }}
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">সাংস্কৃতিক বিষয় সম্পাদনা</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">বিষয়ের নাম (বাংলায়) *</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="বাংলায় বিষয়ের নাম লিখুন" value="{{ old('name', $subject->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">বর্ণনা</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="বিষয়ের বর্ণনা লিখুন">{{ old('description', $subject->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">বিভাগ</label>
                                <select class="form-select" id="category" name="category">
                                    <option value="">বিভাগ নির্বাচন করুন</option>
                                    <option value="Religious Studies" {{ old('category', $subject->category) == 'Religious Studies' ? 'selected' : '' }}>ধর্মীয় অধ্যয়ন</option>
                                    <option value="Arts & Culture" {{ old('category', $subject->category) == 'Arts & Culture' ? 'selected' : '' }}>শিল্প ও সংস্কৃতি</option>
                                    <option value="Communication Skills" {{ old('category', $subject->category) == 'Communication Skills' ? 'selected' : '' }}>যোগাযোগ দক্ষতা</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">অবস্থা *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="active" {{ old('status', $subject->status) == 'active' ? 'selected' : '' }}>সক্রিয়</option>
                                    <option value="inactive" {{ old('status', $subject->status) == 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="sort_order" class="form-label">সাজানোর ক্রম</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" placeholder="সাজানোর ক্রম লিখুন" value="{{ old('sort_order', $subject->sort_order) }}">
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>বিষয় আপডেট
                        </button>
                        <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>বাতিল
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1.25rem 1.5rem;
        font-weight: 600;
    }

    .card-body {
        padding: 1.5rem;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 0.75rem;
    }

    /* Ensure form elements are clickable */
    input, textarea, select, button {
        pointer-events: auto !important;
        position: relative !important;
        z-index: 10 !important;
    }

    /* Remove hover effects that might cause jumping */
    .btn-primary:hover {
        background-color: var(--primary-hover);
    }

    /* Ensure labels don't block inputs */
    label {
        pointer-events: none;
    }
</style>
@endsection
