@extends('admin.layouts.app')

@section('title', 'Courses — Admin')

@section('content')
  <div class="admin-header">
    <div>
      <h2 style="margin:0;font-size:20px">Courses</h2>
      <div class="muted">Manage site courses</div>
    </div>

    <div>
      <a class="btn" href="{{ route('admin.courses.create') }}">Add Course</a>
    </div>
  </div>

  <div class="card table-wrapper" aria-live="polite">
    @if($courses->isEmpty())
      <div style="padding:36px;text-align:center;color:#64748b">
        No courses yet — <a href="{{ route('admin.courses.create') }}">create the first course</a>.
      </div>
    @else
      <table class="admin-table" role="table">
        <thead>
          <tr>
            <th style="width:84px">Image</th>
            <th>Title</th>
            <th style="width:160px">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($courses as $course)
            <tr>
              <td>
                @if($course->feature_image_url)
                  <img src="{{ $course->feature_image_url }}" alt="{{ $course->title }}" style="height:56px;width:84px;border-radius:8px;object-fit:cover">
                @elseif($course->thumbnail)
                  <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" style="height:56px;width:84px;border-radius:8px;object-fit:cover">
                @else
                  <div style="height:56px;width:84px;border-radius:8px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#9aa5b1">—</div>
                @endif

                @if($course->video_url)
                  <div style="margin-top:8px"><a class="muted" href="{{ $course->video_url }}" target="_blank">YouTube</a></div>
                @elseif($course->video)
                  <div style="margin-top:8px"><a class="muted" href="{{ asset('storage/' . $course->video) }}" target="_blank">Video file</a></div>
                @endif
              </td>

              <td>
                <div style="font-weight:600">{{ $course->title }}</div>
                <div class="muted" style="margin-top:6px">{{ $course->subtitle }}</div>
              </td>

              <td>
                <a class="link" href="{{ route('admin.courses.edit', $course) }}">Edit</a>

                <form class="inline" method="POST" action="{{ route('admin.courses.destroy', $course) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="link" onclick="return confirm('Delete this course?')">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  @if(method_exists($courses, 'links'))
    {{ $courses->links() }}
  @endif
@endsection
