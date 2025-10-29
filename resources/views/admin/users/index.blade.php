@extends('layouts.admin')

@section('page-title')
সদস্য ব্যবস্থাপনা
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">সমস্ত সদস্য</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>আইডি</th>
                                <th>নাম</th>
                                <th>ইমেইল</th>
                                <th>ভূমিকা</th>
                                <th>যোগদানের তারিখ</th>
                                <th>কার্যক্রম</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->student_role === 'admin')
                                        <span class="badge bg-danger">অ্যাডমিন</span>
                                    @elseif($user->student_role === 'teacher')
                                        <span class="badge bg-info">শিক্ষক</span>
                                    @elseif($user->student_role === 'workshop participant')
                                        <span class="badge bg-warning">ওয়ার্কশপ অংশগ্রহণকারী</span>
                                    @elseif($user->student_role === 'regular member')
                                        <span class="badge bg-success">নিয়মিত সদস্য</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $user->student_role ?? 'প্রযোজ্য নয়' }}</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info">দেখুন</a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">সম্পাদনা</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('আপনি কি নিশ্চিত যে আপনি এই সদস্যকে মুছে ফেলতে চান?')">মুছুন</button>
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
