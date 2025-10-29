@extends('layouts.admin')

@section('title', 'Edit Workshop Student')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Edit Workshop Student</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.workshop.update', $workshopStudent->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name (English)</label>
                            <input type="text" class="form-control" id="name" value="{{ $workshopStudent->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="name_bn" class="form-label">Name (Bangla)</label>
                            <input type="text" class="form-control" id="name_bn" value="{{ $workshopStudent->name_bn }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="workshop_completion_date" class="form-label">Completion Date *</label>
                            <input type="date" class="form-control" id="workshop_completion_date" name="workshop_completion_date"
                                   value="{{ $workshopStudent->workshop_completion_date ? $workshopStudent->workshop_completion_date->format('Y-m-d') : '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="workshop_completion_subject" class="form-label">Completion Subject *</label>
                            <input type="text" class="form-control" id="workshop_completion_subject" name="workshop_completion_subject"
                                   value="{{ $workshopStudent->workshop_completion_subject }}" required>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Workshop Student
                            </button>
                            <a href="{{ route('admin.workshop.show', $workshopStudent->id) }}" class="btn btn-secondary">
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
