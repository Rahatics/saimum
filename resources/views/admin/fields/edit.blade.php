@extends('layouts.admin')

@section('page-title')
ফিল্ড সম্পাদনা
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">ফিল্ড সম্পাদনা</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.forms.index') }}">ফর্মসমূহ</a></li>
                        <li class="breadcrumb-item active">ফিল্ড সম্পাদনা</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">ফিল্ড: {{ $field->label }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.fieldedit.update', $field) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fieldLabel" class="form-label">ফিল্ড শিরোনাম *</label>
                                    <input type="text" class="form-control" id="fieldLabel" name="label" value="{{ old('label', $field->label) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fieldName" class="form-label">ফিল্ড নাম/স্লাগ *</label>
                                    <input type="text" class="form-control" id="fieldName" name="name" value="{{ old('name', $field->name) }}" required>
                                    <div class="form-text">এটি ডাটাবেজ কলাম হিসেবে ব্যবহৃত হবে</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fieldType" class="form-label">ফিল্ড টাইপ</label>
                                    <select class="form-select" id="fieldType" name="type">
                                        <option value="text" {{ old('type', $field->type) == 'text' ? 'selected' : '' }}>টেক্সট</option>
                                        <option value="number" {{ old('type', $field->type) == 'number' ? 'selected' : '' }}>সংখ্যা</option>
                                        <option value="email" {{ old('type', $field->type) == 'email' ? 'selected' : '' }}>ইমেইল</option>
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
                        </div>

                        <div class="row" id="optionsRow">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="fieldOptions" class="form-label">অপশনসমূহ (প্রতি লাইনে একটি করে)</label>
                                    <textarea class="form-control" id="fieldOptions" name="options" rows="5">{{ old('options', isset($field->options) && is_array($field->options) ? implode("\n", $field->options) : (isset($field->options) ? $field->options : '')) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="fieldRequired" name="required" {{ old('required', $field->required) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fieldRequired">প্রয়োজনীয়</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="fieldVisible" name="visible" {{ old('visible', $field->visible) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fieldVisible">দৃশ্যমান</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="fieldEditable" name="editable" {{ old('editable', $field->editable) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fieldEditable">সম্পাদনাযোগ্য</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.forms.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>ফিরে যান
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>সংরক্ষণ করুন
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">ফিল্ড টেমপ্লেট</h5>
                </div>
                <div class="card-body">
                    @if($field->is_template)
                        <p class="text-success small">এই ফিল্ডটি টেমপ্লেট হিসেবে সংরক্ষিত হয়েছে।</p>
                    @else
                        <p class="text-muted small">এই ফিল্ডটি টেমপ্লেট হিসেবে সংরক্ষণ করুন যাতে ভবিষ্যতে অন্যান্য ফর্মে ব্যবহার করতে পারেন।</p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" id="saveAsTemplateBtn" data-url="{{ route('admin.fieldedit.saveAsTemplate', $field) }}">
                                <i class="fas fa-save me-1"></i>টেমপ্লেট হিসেবে সংরক্ষণ করুন
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">ফিল্ড অপশন</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteFieldModal">
                            <i class="fas fa-trash me-1"></i>ফিল্ড মুছে ফেলুন
                        </button>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">ফিল্ড তথ্য</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <th>আইডি</th>
                                <td>{{ $field->id }}</td>
                            </tr>
                            <tr>
                                <th>ফর্ম আইডি</th>
                                <td>{{ $field->form_id ?? 'N/A (টেমপ্লেট)' }}</td>
                            </tr>
                            <tr>
                                <th>টেমপ্লেট</th>
                                <td>{{ $field->is_template ? 'হ্যাঁ' : 'না' }}</td>
                            </tr>
                            <tr>
                                <th>তৈরি হওয়ার সময়</th>
                                <td>{{ $field->created_at->format('d M, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>আপডেট হওয়ার সময়</th>
                                <td>{{ $field->updated_at->format('d M, Y h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Field Modal -->
<div class="modal fade" id="deleteFieldModal" tabindex="-1" aria-labelledby="deleteFieldModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteFieldModalLabel">ফিল্ড মুছে ফেলুন</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                আপনি কি নিশ্চিত যে আপনি "{{ $field->label }}" ফিল্ডটি মুছে ফেলতে চান? এই কাজটি পূর্বাবস্থায় ফেরানো যাবে না।
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল করুন</button>
                <form action="{{ route('admin.fieldedit.destroy', $field) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">হ্যাঁ, মুছে ফেলুন</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fieldTypeSelect = document.getElementById('fieldType');
        const optionsRow = document.getElementById('optionsRow');

        // Initialize options row visibility based on field type
        function updateOptionsVisibility() {
            if (['select', 'checkbox', 'radio'].includes(fieldTypeSelect.value)) {
                optionsRow.style.display = 'block';
            } else {
                optionsRow.style.display = 'none';
            }
        }

        // Set initial state
        updateOptionsVisibility();

        // Update when field type changes
        fieldTypeSelect.addEventListener('change', updateOptionsVisibility);

        // Handle save as template
        const saveAsTemplateBtn = document.getElementById('saveAsTemplateBtn');
        if (saveAsTemplateBtn) {
            saveAsTemplateBtn.addEventListener('click', function() {
                // Get the URL from the data attribute
                const url = this.getAttribute('data-url');

                // Make AJAX call to save field as template
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        // Add any additional data needed for template saving
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('ফিল্ডটি সফলভাবে টেমপ্লেট হিসেবে সংরক্ষণ করা হয়েছে!');
                        // Reload the page to show the updated status
                        location.reload();
                    } else {
                        alert('টেমপ্লেট সংরক্ষণে ত্রুটি হয়েছে।');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('টেমপ্লেট সংরক্ষণে ত্রুটি হয়েছে।');
                });
            });
        }
    });
</script>
@endpush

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

    .btn-success {
        background-color: #28a745;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 0.75rem;
    }

    .modal-content {
        border-radius: 12px;
    }
</style>
@endsection
