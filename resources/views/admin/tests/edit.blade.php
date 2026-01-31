@extends('admin.layouts.app')

@section('title', 'Edit Test — Admin')

@section('content')
  <h2 class="text-lg font-semibold">Edit Test</h2>

  <div class="card">
    <form method="POST" action="{{ route('admin.tests.update', $test) }}" enctype="multipart/form-data">
      @csrf @method('PUT')

      <div class="form-row">
        <label for="title">Title</label>
        <input id="title" name="title" class="input" value="{{ old('title', $test->title) }}" required>
        @error('title')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="feature_image">Feature image (optional)</label>
        <input id="feature_image" name="feature_image" type="file" accept="image/*" class="input">
        @if($test->feature_image_url)
          <div style="margin-top:8px"><img src="{{ $test->feature_image_url }}" alt="feature" style="max-width:180px;border-radius:6px"></div>
        @endif
        @error('feature_image')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div>
          <label for="marks">Marks</label>
          <input id="marks" name="marks" type="number" class="input" value="{{ old('marks', $test->marks) }}">
          @error('marks')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div>
          <label for="minutes">Minutes</label>
          <input id="minutes" name="minutes" type="number" class="input" value="{{ old('minutes', $test->minutes) }}">
          @error('minutes')<div class="field-error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-row">
        <label for="questions_count">Question count</label>
        <div style="display:flex;gap:10px;align-items:center;">
          <input id="questions_count" name="questions_count" class="input" type="number" value="{{ old('questions_count', $test->questions_count) }}" min="1" max="1000" required aria-required="true">
          <small class="muted">Enter how many questions this test contains (min 1, max 1000)</small>
        </div>
        @error('questions_count')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="test_number">Test number</label>
        <input id="test_number" name="test_number" type="number" class="input" value="{{ old('test_number', $test->test_number) }}">
      </div>

      <div class="form-row">
        <label for="attempts_allowed">Attempts allowed</label>
        <input id="attempts_allowed" name="attempts_allowed" type="number" class="input" value="{{ old('attempts_allowed', $test->attempts_allowed) }}">
      </div>

      <div class="form-row">
        <label for="description">Notes (optional)</label>
        <textarea id="description" name="description" class="textarea">{{ old('description', $test->description) }}</textarea>
      </div>

      <div class="form-row">
        <button class="btn">Update</button>
      </div>
    </form>
  </div>
@endsection