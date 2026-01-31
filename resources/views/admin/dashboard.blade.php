@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Admin control panel')

@section('content')
  <div style="display:flex;gap:16px;align-items:stretch;margin-bottom:16px">
    <div class="card" style="flex:1">
      <div style="font-size:13px;color:#64748b">Courses</div>
      <div style="font-size:28px;font-weight:700">{{ $coursesCount }}</div>
      <div style="margin-top:10px"><a class="link" href="{{ route('admin.courses.index') }}">Manage courses</a></div>
    </div>

    <div class="card" style="width:260px;flex:0">
      <div style="font-size:13px;color:#64748b">Quick actions</div>
      <div style="margin-top:8px">
        <a class="btn" href="{{ route('admin.courses.create') }}">Create course</a>
      </div>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-top:0">Latest courses</h3>
    <ul>
      @forelse($latestCourses as $c)
        <li style="padding:8px 0;border-top:1px solid #f1f5f9">{{ $c->title }} <small style="color:#94a3b8">— {{ $c->created_at->diffForHumans() }}</small></li>
      @empty
        <li>No courses yet.</li>
      @endforelse
    </ul>
  </div>
@endsection
