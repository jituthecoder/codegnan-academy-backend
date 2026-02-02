<nav class="menu" aria-label="Admin menu">
  <a class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>

  <div class="menu-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" data-menu="courses">
    <div class="menu-item-label" style="display:flex;justify-content:space-between;align-items:center;gap:8px">
      <div style="display:flex;align-items:center;gap:8px">
        <a class="menu-link" href="{{ route('admin.courses.index') }}">Courses</a>
        <span class="badge" aria-hidden="true">{{ \App\Models\Course::count() }}</span>
      </div>

      <div style="display:flex;align-items:center;gap:8px">
        <button class="menu-item-toggle" aria-controls="submenu-courses" aria-expanded="{{ request()->routeIs('admin.courses.*') ? 'true' : 'false' }}" aria-label="Toggle Courses submenu">▾</button>
      </div>
    </div>

    <div id="submenu-courses" class="submenu" role="menu" aria-hidden="{{ request()->routeIs('admin.courses.*') ? 'false' : 'true' }}">
      <div role="none"><a role="menuitem" href="{{ route('admin.courses.create') }}">Add new</a></div>
      <div role="none"><a role="menuitem" href="{{ route('admin.courses.index') }}">All</a></div>
    </div>
  </div>

  <div class="menu-item {{ request()->is('admin/blogs*') ? 'active' : '' }}" data-menu="blogs">
    <div class="menu-item-label">
      <a class="menu-link" href="#">Blogs</a>
      <button class="menu-item-toggle" aria-controls="submenu-blogs" aria-expanded="false" aria-label="Toggle Blogs submenu">▾</button>
    </div>
    <div id="submenu-blogs" class="submenu" role="menu" aria-hidden="true">
      <div role="none"><a role="menuitem" href="#">Add new</a></div>
      <div role="none"><a role="menuitem" href="#">All</a></div>
    </div>
  </div>

  <div class="menu-item {{ request()->is('admin/tests*') ? 'active' : '' }}" data-menu="tests">
    <div class="menu-item-label">
      <a class="menu-link" href="{{ route('admin.tests.index') }}">Tests</a>
      <button class="menu-item-toggle" aria-controls="submenu-tests" aria-expanded="false" aria-label="Toggle Tests submenu">▾</button>
    </div>
    <div id="submenu-tests" class="submenu" role="menu" aria-hidden="true">
      <div role="none"><a role="menuitem" href="{{ route('admin.tests.create') }}">Add new</a></div>
      <div role="none"><a role="menuitem" href="{{ route('admin.tests.index') }}">All</a></div>
    </div>
  </div>

  <div class="menu-item {{ request()->routeIs('admin.bundles.*') ? 'active' : '' }}" data-menu="bundles">
    <div class="menu-item-label" style="display:flex;justify-content:space-between;align-items:center;gap:8px">
      <div style="display:flex;align-items:center;gap:8px">
        <a class="menu-link" href="{{ route('admin.bundles.index') }}">Bundles</a>
        <span class="badge" aria-hidden="true">{{ \App\Models\Bundle::count() }}</span>
      </div>

      <div style="display:flex;align-items:center;gap:8px">
        <button class="menu-item-toggle" aria-controls="submenu-bundles" aria-expanded="{{ request()->routeIs('admin.bundles.*') ? 'true' : 'false' }}" aria-label="Toggle Bundles submenu">▾</button>
      </div>
    </div>

    <div id="submenu-bundles" class="submenu" role="menu" aria-hidden="{{ request()->routeIs('admin.bundles.*') ? 'false' : 'true' }}">
      <div role="none"><a role="menuitem" href="{{ route('admin.bundles.create') }}">Add new</a></div>
      <div role="none"><a role="menuitem" href="{{ route('admin.bundles.index') }}">All</a></div>
    </div>
  </div>
</nav>
