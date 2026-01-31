@extends('admin.layouts.app')

@section('title', 'Edit Course — Admin')

@section('content')
  <h2 class="text-lg font-semibold">Edit Course</h2>

  <div class="card">
    <form method="POST" action="{{ route('admin.courses.update', $course) }}" novalidate enctype="multipart/form-data">
      @csrf @method('PUT')

      <div class="form-row">
        <label for="title">Title <span class="muted">(required)</span></label>
        <input id="title" name="title" value="{{ old('title', $course->title) }}" class="input" required aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}">
        @error('title')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="subtitle">Subtitle <span class="muted">(optional)</span></label>
        <input id="subtitle" name="subtitle" value="{{ old('subtitle', $course->subtitle) }}" class="input">
        @error('subtitle')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="description">Short description <span class="muted">(optional)</span></label>
        <textarea id="description" name="description" class="textarea" aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}">{{ old('description', $course->description) }}</textarea>
        @error('description')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="feature_image">Feature image <span class="muted">(jpg, png — max 2MB)</span></label>
        @if($course->feature_image_url)
          <div style="margin-bottom:8px"><img src="{{ $course->feature_image_url }}" alt="{{ $course->title }}" style="height:80px;border-radius:8px;object-fit:cover"></div>
        @endif
        <input id="feature_image" name="feature_image" type="file" accept="image/*" class="input">
        @error('feature_image')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="video_url">Video (YouTube URL preferred)</label>
        <input id="video_url" name="video_url" placeholder="https://youtu.be/xxxx or https://www.youtube.com/watch?v=xxxx" class="input" value="{{ old('video_url', $course->video_url ?? '') }}">
        @if($course->video_url)
          <div class="muted" style="margin-top:8px"><a href="{{ $course->video_url }}" target="_blank">Current video link</a></div>
        @endif
        @error('video_url')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="video">Or upload a video (mp4/webm — max 10MB)</label>
        @if($course->video)
          <div style="margin-bottom:8px"><a href="{{ asset('storage/' . $course->video) }}" target="_blank">Current uploaded video</a></div>
        @endif
        <input id="video" name="video" type="file" accept="video/*" class="input">
        @error('video')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="content">Content <span class="muted">(required)</span></label>
        <textarea id="content" name="content" class="textarea" required aria-invalid="{{ $errors->has('content') ? 'true' : 'false' }}">{{ old('content', $course->content) }}</textarea>
        @error('content')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <button class="btn">Update</button>
      </div>
    </form>
  </div>

  @if($errors->any())
    <script>document.querySelector('[aria-invalid="true"]')?.focus();</script>
  @endif
@endsection
