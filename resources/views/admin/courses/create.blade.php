@extends('admin.layouts.app')

@section('title', 'Create Course — Admin')

@section('content')
  <h2 class="text-lg font-semibold">Create Course</h2>

  <div class="card" role="region" aria-labelledby="create-course-title">
    <form method="POST" action="{{ route('admin.courses.store') }}" novalidate enctype="multipart/form-data">
      @csrf

      <div class="form-row">
        <label for="title">Title <span class="muted">(required)</span></label>
        <input id="title" name="title" placeholder="Title" class="input" required value="{{ old('title') }}" aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}">
        @error('title')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="subtitle">Subtitle <span class="muted">(optional)</span></label>
        <input id="subtitle" name="subtitle" placeholder="Subtitle" class="input" value="{{ old('subtitle') }}">
        @error('subtitle')<div class="field-error">{{ $message }}</div>@enderror
        @if(!old('subtitle'))<div class="muted">A short subtitle improves discoverability.</div>@endif
      </div>

      <div class="form-row">
        <label for="description">Short description <span class="muted">(optional)</span></label>
        <textarea id="description" name="description" class="textarea" placeholder="Short description" aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}">{{ old('description') }}</textarea>
        @error('description')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="feature_image">Feature image <span class="muted">(jpg, png — max 2MB)</span></label>
        <input id="feature_image" name="feature_image" type="file" accept="image/*" class="input">
        @error('feature_image')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="video_url">Video (YouTube URL preferred)</label>
        <input id="video_url" name="video_url" placeholder="https://youtu.be/xxxx or https://www.youtube.com/watch?v=xxxx" class="input" value="{{ old('video_url') }}">
        <div class="muted">You can paste a YouTube link here. Uploading a video file is still supported but not recommended.</div>
        @error('video_url')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="video">Or upload a video (mp4/webm — max 10MB)</label>
        <input id="video" name="video" type="file" accept="video/*" class="input">
        @error('video')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="content">Content <span class="muted">(required)</span></label>
        <textarea id="content" name="content" class="textarea" placeholder="Full course content" required aria-invalid="{{ $errors->has('content') ? 'true' : 'false' }}">{{ old('content') }}</textarea>
        @error('content')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <button class="btn">Create</button>
      </div>
    </form>
  </div>

  @if($errors->any())
    <script>
      // focus first invalid field for better UX
      (function(){
        var el = document.querySelector('[aria-invalid="true"]');
        if(el && el.focus) el.focus();
      })();
    </script>
  @endif
@endsection
