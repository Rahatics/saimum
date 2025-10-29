@extends('layouts.admin')

@section('title', 'Workshop Students')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Workshop Students</h3>
                    <a href="{{ route('admin.workshop.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Workshop Student
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Completion Date</th>
                                    <th>Subject</th>
                                    <th>Registration No</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($workshopStudents as $student)
                                    <tr>
                                        <td>{{ $student->id }}</td>
                                        <td>{{ $student->name_bn }} ({{ $student->name }})</td>
                                        <td>{{ $student->workshop_completion_date ? $student->workshop_completion_date->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $student->workshop_completion_subject ?? 'N/A' }}</td>
                                        <td>{{ $student->workshop_registration_no ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.workshop.show', $student->id) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.workshop.edit', $student->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('admin.workshop.convertToRegular', $student->id) }}"
                                                   class="btn btn-success btn-sm"
                                                   onclick="return confirm('Are you sure you want to convert this workshop student to a regular student?')">
                                                    <i class="fas fa-graduation-cap"></i> Convert
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No workshop students found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
