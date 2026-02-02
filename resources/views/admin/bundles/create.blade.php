@extends('admin.layouts.app')

@section('title', 'Create Bundle — Admin')

@section('content')
  <h2 class="text-lg font-semibold">Create Bundle</h2>

  <div class="card" role="region" aria-labelledby="create-bundle-title">
    <form method="POST" action="{{ route('admin.bundles.store') }}" novalidate enctype="multipart/form-data">
      @csrf

      <div class="form-row">
        <label for="title">Title <span class="muted">(required)</span></label>
        <input id="title" name="title" placeholder="Title" class="input" required value="{{ old('title') }}" aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}">
        @error('title')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="description">Short description <span class="muted">(optional)</span></label>
        <textarea id="description" name="description" class="textarea" placeholder="Short description">{{ old('description') }}</textarea>
        @error('description')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="feature_image">Feature image <span class="muted">(jpg, png — max 2MB)</span></label>
        <input id="feature_image" name="feature_image" type="file" accept="image/*" class="input">
        @error('feature_image')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="number_of_courses">Number of courses</label>
        <input id="number_of_courses" name="number_of_courses" type="number" min="0" class="input" value="{{ old('number_of_courses', 0) }}">
        @error('number_of_courses')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="price">Price (USD)</label>
        <input id="price" name="price" type="text" class="input" value="{{ old('price', '0.00') }}" placeholder="0.00">
        @error('price')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label for="expires_on">Expires on</label>
        <input id="expires_on" name="expires_on" type="date" class="input" value="{{ old('expires_on') }}">
        @error('expires_on')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <button class="btn">Create</button>
      </div>
    </form>
  </div>

  @if($errors->any())
    <script>
      (function(){
        var el = document.querySelector('[aria-invalid="true"]');
        if(el && el.focus) el.focus();
      })();
    </script>
  @endif
@endsection
