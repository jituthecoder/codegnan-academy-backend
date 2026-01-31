<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name', 'Laravel'))</title>
  <link rel="stylesheet" href="/css/app.css">
  <style>
    /* Minimal shared styles used by auth + simple pages */
    body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:#f8fafc; color:#111827; }
    .container { max-width:980px; margin:28px auto; padding:0 18px; }
    .card { background:#fff; border:1px solid #e6e9ee; padding:18px; border-radius:10px; box-shadow:0 1px 0 rgba(2,6,23,0.02); }
    .form-row { margin-bottom:12px; }
    .input { width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e6e9ee; }
    .textarea{ width:100%; min-height:120px; padding:10px 12px; border-radius:8px; border:1px solid #e6e9ee; }
    .btn{ background:#0ea5a0; color:#fff; padding:8px 12px; border-radius:8px; border:0; cursor:pointer; }
    a { color:#0ea5a0; }
    header.site-header{ display:flex; justify-content:space-between; align-items:center; padding:16px 0; }
    .brand{ font-weight:700; color:#0f172a; }
    nav a{ margin-left:12px; color:#374151; text-decoration:none; }
  </style>
  @stack('head')
</head>
<body>
  <div class="container">
    <header class="site-header">
      <div class="brand">{{ config('app.name', 'Codegnan') }}</div>
      <nav>
        @if(auth()->check())
          <span style="color:#6b7280">{{ auth()->user()->name }}</span>
          <form style="display:inline" method="POST" action="{{ route('logout') }}">@csrf <button class="btn" style="background:#ef4444;margin-left:8px">Sign out</button></form>
        @else
          <a href="{{ route('login') }}">Log in</a>
        @endif
      </nav>
    </header>

    <main>
      @yield('content')
    </main>

    <footer style="margin-top:28px;color:#94a3b8;font-size:13px">&copy; {{ date('Y') }} {{ config('app.name', 'Codegnan') }}</footer>
  </div>

  @stack('scripts')
</body>
</html>
