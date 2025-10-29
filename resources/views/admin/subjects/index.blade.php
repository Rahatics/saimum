@extends('layouts.admin')

@section('page-title')
বিষয়সমূহ
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">সাংস্কৃতিক বিষয় ব্যবস্থাপনা</h5>
                <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>নতুন বিষয় তৈরি করুন
                </a>
            </div>
            <div class="card-body">
                <p>সংগঠনে প্রস্তাবিত সমস্ত সাংস্কৃতিক এবং ধর্মীয় বিষয়গুলি পরিচালনা করুন।</p>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>নাম</th>
                                <th>বর্ণনা</th>
                                <th>বিভাগ</th>
                                <th>অবস্থা</th>
                                <th>সাজানোর ক্রম</th>
                                <th>কার্যক্রম</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $subject)
                            <tr>
                                <td>{{ $subject->name }}</td>
                                <td>{{ Str::limit($subject->description, 50) }}</td>
                                <td>{{ $subject->category ?? 'প্রযোজ্য নয়' }}</td>
                                <td>
                                    @if($subject->status === 'active')
                                        <span class="badge bg-success">সক্রিয়</span>
                                    @else
                                        <span class="badge bg-secondary">নিষ্ক্রিয়</span>
                                    @endif
                                </td>
                                <td>{{ $subject->sort_order }}</td>
                                <td>
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-primary">সম্পাদনা</a>
                                    <a href="{{ route('admin.subjects.show', $subject) }}" class="btn btn-sm btn-info">দেখুন</a>
                                    <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('আপনি কি নিশ্চিত যে আপনি এই বিষয়টি মুছে ফেলতে চান?')">মুছুন</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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
</style>
@endsection

@section('scripts')
<script>
    // You can add JavaScript functionality here if needed
</script>
@endsection
