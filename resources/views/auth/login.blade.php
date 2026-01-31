@extends('layouts.app')

@section('title', 'Login')

@section('content')
  <div style="max-width:420px;margin:40px auto">
    <div class="card">
      <h2 style="margin-top:0">Sign in</h2>

      @if($errors->any())
        <div style="color:#b91c1c;margin-bottom:12px">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-row">
          <label>Email</label>
          <input class="input" name="email" type="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-row">
          <label>Password</label>
          <input class="input" name="password" type="password" required>
        </div>

        <div class="form-row" style="display:flex;justify-content:space-between;align-items:center">
          <label style="font-size:13px"><input type="checkbox" name="remember"> Remember me</label>
          <button class="btn">Sign in</button>
        </div>
      </form>

      <div style="margin-top:12px;color:#6b7280;font-size:13px">Use <strong>admin@codegnan.com</strong> / <strong>admin123</strong> if you seeded the DB.</div>
    </div>
  </div>
@endsection
