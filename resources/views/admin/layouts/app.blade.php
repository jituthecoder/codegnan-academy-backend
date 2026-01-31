<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Admin') — Codegnan</title>
  <link rel="stylesheet" href="/css/app.css">
  <style>
    /* Admin layout — improved spacing, badges and hover states */
    :root{ --sidebar:#0b1220; --muted:#94a3b8; --card:#ffffff; --accent:#0ea5a0; }
    body{ font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:#f8fafc; color:#0f172a; }
    .admin-wrap{ display:flex; min-height:100vh; }

    /* SIDEBAR */
    .sidebar{ width:260px; background:var(--sidebar); color:#cbd5e1; padding:28px 20px; position:relative; }
    .brand{ color:#fff; font-weight:700; margin-bottom:1.25rem; font-size:15px; }
    .menu{ margin-top:0.8rem; }
    .menu-item{ padding:8px 12px; border-radius:8px; color:inherit; display:block; transition:background .15s, transform .06s; }
    .menu-item:hover{ background:rgba(255,255,255,0.02); transform:translateY(-1px); }
    .menu-item.active{ background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); box-shadow:inset 0 1px 0 rgba(255,255,255,0.02); }
    .submenu{ margin-left:8px; margin-top:6px; color:var(--muted); font-size:0.95rem; }
    .badge{ background:rgba(255,255,255,0.03); color:#cbd5e1; padding:2px 8px; border-radius:999px; font-size:12px; margin-left:8px; }

    /* CONTENT */
    .content{ flex:1; padding:28px 36px; }
    .topbar{ display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:18px; }
    .topbar .meta{ color:#475569; font-size:13px; }
    .card{ background:var(--card); border:1px solid #eef2f6; padding:20px; border-radius:12px; box-shadow:0 6px 20px rgba(6,8,15,0.03); }
    .admin-header{ display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
    .btn{ background:var(--accent); color:#fff; padding:8px 14px; border-radius:8px; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }

    /* Forms */
    .input, .textarea{ width:100%; padding:10px 12px; border:1px solid #e6e9ee; border-radius:10px; background:transparent; }
    .form-row{ margin-bottom:14px; }
    .form-row label{ display:block; font-size:13px; color:#475569; margin-bottom:6px; }
    .field-error{ color:#b91c1c; font-size:13px; margin-top:6px; }
    .muted{ color:#94a3b8; font-size:13px; }
    .table-wrapper{ border-radius:12px; overflow:hidden; }
    table.admin-table{ width:100%; border-collapse:collapse; }
    table.admin-table thead{ background:#fbfdff; color:#334155; }
    table.admin-table th, table.admin-table td{ padding:16px 20px; text-align:left; }
    table.admin-table tbody tr + tr{ border-top:1px solid #f1f5f9; }
    .link{ color:var(--accent); margin-right:10px; text-decoration:none; }

    /* responsive */
    @media (max-width:900px){ .sidebar{ display:none; } .content{ padding:18px; } }

    /* explicit link colors to avoid browser defaults */
    .sidebar a, .sidebar a:visited { color: inherit; text-decoration: none; }
    .sidebar .menu-link { color: #cbd5e1; text-decoration:none; }
    .sidebar .menu-link:hover, .sidebar .menu-item.active .menu-link { color: #ffffff; }
    .sidebar .submenu a { color: #9aa5b1; display:block; padding:6px 0; }
    .sidebar .submenu { background: rgba(255,255,255,0.01); padding:10px 12px; border-radius:10px; margin-top:10px; }
    .sidebar .submenu[aria-hidden="true"]{ display:none; }
    .menu-item-toggle{ background:transparent;border:0;color:#94a3b8;cursor:pointer;padding:4px 6px;border-radius:6px }
    .menu-item-toggle:focus{ outline:3px solid rgba(14,165,160,0.12); outline-offset:3px }
    .menu-item .badge{ margin-left:8px; background:rgba(255,255,255,0.03); color:#cbd5e1; padding:2px 8px; border-radius:999px; font-size:12px }
  </style>
</head>
<body>
  <div class="admin-wrap">
    <aside class="sidebar" role="navigation">
      <div class="brand">Codegnan — Admin</div>

      @include('admin.partials.sidebar')

      <div style="position: absolute; bottom:20px; left:20px; right:20px;">
        <div style="font-size:13px;color:#9aa5b1">Signed in as</div>
        <div style="font-weight:600;color:#fff;margin-top:4px">{{ auth()->user()->name }}</div>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:10px">
          @csrf
          <button type="submit" class="btn" style="background:#ef4444">Sign out</button>
        </form>
      </div>
    </aside>

    <main class="content">
      <div class="topbar">
        <div>
          <h1 style="margin:0; font-size:18px">@yield('title', 'Dashboard')</h1>
          <div style="color:#64748b; font-size:13px">@yield('subtitle')</div>
        </div>

        <div class="meta">Welcome, <strong>{{ auth()->user()->name }}</strong></div>
      </div>

      <div class="container">
        @include('admin.partials.alerts')
        @yield('content')
      </div>
    </main>
  </div>

  <script>
    // Sidebar submenu toggle — progressive enhancement and keyboard accessible
    (function(){
      var toggles = document.querySelectorAll('.menu-item-toggle');
      toggles.forEach(function(btn){
        var id = btn.getAttribute('aria-controls');
        var submenu = document.getElementById(id);

        function setOpen(open){
          btn.setAttribute('aria-expanded', open ? 'true' : 'false');
          submenu && submenu.setAttribute('aria-hidden', open ? 'false' : 'true');
        }

        // initialize from server-rendered state
        setOpen(btn.getAttribute('aria-expanded') === 'true');

        btn.addEventListener('click', function(e){
          e.preventDefault();
          setOpen(btn.getAttribute('aria-expanded') !== 'true');
        });

        btn.addEventListener('keydown', function(e){
          if(e.key === 'Enter' || e.key === ' ') { e.preventDefault(); btn.click(); }
        });
      });
    })();
  </script>
</body>
</html>
