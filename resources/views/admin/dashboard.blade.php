@extends('layouts.admin')

@section('page-title')
ড্যাশবোর্ড
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">অ্যাডমিন ড্যাশবোর্ড</h5>
            </div>
            <div class="card-body">
                <p>স্বাগতম, {{ Auth::user()->name }}! আপনি একজন {{ Auth::user()->user_role }} হিসাবে লগ ইন করেছেন।</p>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6>শুরু করা</h6>
                        <ul>
                            <li>সদস্যদের পরিচালনা এবং অনুমতি</li>
                            <li>সাংস্কৃতিক প্রোগ্রাম তৈরি এবং সম্পাদনা</li>
                            <li>সংগঠনের কার্যকলাপ পর্যবেক্ষণ</li>
                            <li>প্রতিবেদন এবং বিশ্লেষণ দেখুন</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>দ্রুত লিংক</h6>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.applicants.index') }}" class="btn btn-primary">আবেদনসমূহ</a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">সদস্য পরিচালনা</a>
                            <a href="{{ route('admin.forms.index') }}" class="btn btn-success">ফর্ম পরিচালনা</a>
                            <a href="{{ route('admin.subjects.index') }}" class="btn btn-info">বিষয় পরিচালনা</a>
                        </div>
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
</style>
@endsection
