@extends('layouts.admin')

@section('title', 'Add Workshop Student')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Add Workshop Student</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.workshop.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="user_id" class="form-label">Select Applicant *</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Choose an applicant</option>
                                @foreach($applicants as $applicant)
                                    <option value="{{ $applicant->id }}">
                                        {{ $applicant->name_bn }} ({{ $applicant->name }}) - ID: {{ $applicant->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="workshop_completion_date" class="form-label">Completion Date *</label>
                            <input type="date" class="form-control" id="workshop_completion_date" name="workshop_completion_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="workshop_completion_subject" class="form-label">Completion Subject *</label>
                            <input type="text" class="form-control" id="workshop_completion_subject" name="workshop_completion_subject" required>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Workshop Student
                            </button>
                            <a href="{{ route('admin.workshop.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
