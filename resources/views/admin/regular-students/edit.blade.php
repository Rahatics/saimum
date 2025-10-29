@extends('layouts.admin')

@section('title', 'Edit Regular Student')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Edit Regular Student</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.regular-students.update', $regularStudent->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name (English)</label>
                            <input type="text" class="form-control" id="name" value="{{ $regularStudent->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="name_bn" class="form-label">Name (Bangla)</label>
                            <input type="text" class="form-control" id="name_bn" value="{{ $regularStudent->name_bn }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student ID *</label>
                            <input type="text" class="form-control" id="student_id" name="student_id"
                                   value="{{ $regularStudent->student_id }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="student_subjects" class="form-label">Subjects *</label>
                            <input type="text" class="form-control" id="student_subjects" name="student_subjects"
                                   value="{{ $regularStudent->student_subjects }}" required>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Regular Student
                            </button>
                            <a href="{{ route('admin.regular-students.show', $regularStudent->id) }}" class="btn btn-secondary">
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
