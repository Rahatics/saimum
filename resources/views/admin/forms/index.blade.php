@extends('layouts.admin')

@section('title', 'ফর্ম তালিকা')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">ফর্ম তালিকা</h4>
                    <div class="card-actions">
                        <a href="{{ route('admin.forms.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> নতুন ফর্ম
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>নাম</th>
                                    <th>বর্ণনা</th>
                                    <th>অবস্থা</th>
                                    <th>রেজিস্ট্রেশন প্রিফিক্স</th>
                                    <th>ফি</th>
                                    <th>ক্রিয়াকলাপ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($forms as $form)
                                    <tr>
                                        <td>{{ $form->name }}</td>
                                        <td>{{ $form->description ?? '-' }}</td>
                                        <td>
                                            @if($form->is_active)
                                                <span class="badge bg-success">সক্রিয়</span>
                                            @else
                                                <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                            @endif
                                        </td>
                                        <td>{{ $form->registration_prefix ?? '-' }}</td>
                                        <td>{{ $form->form_fee ?? 0 }} টাকা</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.forms.show', $form) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> দেখুন
                                                </a>
                                                <a href="{{ route('admin.forms.edit', $form) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> সম্পাদনা
                                                </a>
                                                <form action="{{ route('admin.forms.toggleActive', $form) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-secondary">
                                                        @if($form->is_active)
                                                            <i class="fas fa-times"></i> নিষ্ক্রিয় করুন
                                                        @else
                                                            <i class="fas fa-check"></i> সক্রিয় করুন
                                                        @endif
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">কোন ফর্ম পাওয়া যায়নি</td>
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
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
    border: none;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    border-radius: 8px;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 117, 31, 0.3);
}

.table th {
    font-weight: 600;
    color: var(--secondary);
    border-top: none;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-weight: 500;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.nav-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 500;
    padding: 0.75rem 1.25rem;
    border-radius: 0;
}

.nav-tabs .nav-link.active {
    color: var(--primary-color);
    border-bottom: 3px solid var(--primary-color);
    background-color: transparent;
}

.nav-tabs .nav-link:hover {
    color: var(--primary-hover);
    border-color: transparent;
}

.alert-info {
    border-radius: 8px;
    border: none;
    background-color: rgba(255, 117, 31, 0.1);
}

.alert-info .alert-heading {
    color: var(--primary-color);
}
</style>
@endsection

@section('scripts')
<script>
// You can add JavaScript functionality here if needed
</script>
@endsection
