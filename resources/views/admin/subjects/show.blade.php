@extends('layouts.admin')

@section('page-title')
বিষয় বিস্তারিত - {{ $subject->name }}
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">সাংস্কৃতিক বিষয় বিস্তারিত</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>নাম:</strong> {{ $subject->name }}</p>
                        <p><strong>স্লাগ:</strong> {{ $subject->slug }}</p>
                        <p><strong>বিভাগ:</strong> {{ $subject->category ?? 'প্রযোজ্য নয়' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>অবস্থা:</strong>
                            @if($subject->status === 'active')
                                <span class="badge bg-success">সক্রিয়</span>
                            @else
                                <span class="badge bg-secondary">নিষ্ক্রিয়</span>
                            @endif
                        </p>
                        <p><strong>সাজানোর ক্রম:</strong> {{ $subject->sort_order }}</p>
                        <p><strong>তৈরির তারিখ:</strong> {{ $subject->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>আপডেটের তারিখ:</strong> {{ $subject->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>

                <div class="mt-3">
                    <p><strong>বর্ণনা:</strong></p>
                    <p>{{ $subject->description ?? 'কোন বর্ণনা প্রদান করা হয়নি।' }}</p>
                </div>

                <div class="mt-4">
                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i>বিষয় সম্পাদনা
                    </a>
                    <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>বিষয়সমূহে ফিরে যান
                    </a>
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

    .badge {
        font-weight: 500;
    }
</style>
@endsection
