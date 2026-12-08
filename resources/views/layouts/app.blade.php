<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'TaskFlow') — Project Management</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/taskflow.css') }}" rel="stylesheet">
</head>
<body class="tf-body">
@php
  $unreadCount = auth()->user()->workspaceNotifications()->where('is_read', false)->count();
  $recentNotifications = auth()->user()->workspaceNotifications()->limit(5)->get();
@endphp

<div class="d-flex min-vh-100">
  <!-- Desktop Sidebar -->
  <aside class="tf-sidebar d-none d-lg-flex flex-column justify-content-between bg-white border-end">
    <div class="p-3">
      <div class="d-flex align-items-center gap-2 px-2 py-2 mb-4">
        <span class="tf-brand-icon bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center">
          <i class="bi bi-check2-circle"></i>
        </span>
        <span class="tf-brand-text fw-bold fs-5">TaskFlow</span>
      </div>

      <p class="px-3 text-muted small fw-medium mb-2">Menu</p>
      <nav class="nav flex-column gap-1">
        <a href="{{ route('dashboard') }}" class="nav-link tf-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <i class="bi bi-grid me-2"></i> Dashboard
        </a>
        <a href="{{ route('kanban.index') }}" class="nav-link tf-nav-link {{ request()->routeIs('kanban.*') ? 'active' : '' }}">
          <i class="bi bi-kanban me-2"></i> Tasks
        </a>
        <a href="{{ route('projects.index') }}" class="nav-link tf-nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
          <i class="bi bi-folder2-open me-2"></i> Projects
        </a>
        <a href="{{ route('deadlines.index') }}" class="nav-link tf-nav-link {{ request()->routeIs('deadlines.*') ? 'active' : '' }}">
          <i class="bi bi-calendar-event me-2"></i> Deadlines
        </a>
        <a href="{{ route('team.index') }}" class="nav-link tf-nav-link {{ request()->routeIs('team.*') ? 'active' : '' }}">
          <i class="bi bi-people me-2"></i> Team Members
        </a>
        <a href="{{ route('notifications.index') }}" class="nav-link tf-nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
          <span><i class="bi bi-bell me-2"></i> Notifications</span>
          @if($unreadCount > 0)
            <span class="badge rounded-pill text-bg-danger tabular-nums">{{ $unreadCount }}</span>
          @endif
        </a>
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('admin.index') }}" class="nav-link tf-nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check me-2"></i> Admin Console
          </a>
        @endif
      </nav>

      <hr class="my-3 text-secondary opacity-25">
      <p class="px-3 text-muted small fw-medium mb-2">General</p>
      <nav class="nav flex-column gap-1">
        <a href="{{ route('settings.index') }}" class="nav-link tf-nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
          <i class="bi bi-gear me-2"></i> Settings
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="nav-link tf-nav-link w-100 text-start text-danger border-0 bg-transparent">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
          </button>
        </form>
      </nav>
    </div>

    <div class="p-3 border-top">
      <div class="p-2 bg-light rounded-3 d-flex align-items-center gap-2">
        <span class="tf-avatar-sm">{{ auth()->user()->initials() }}</span>
        <div class="overflow-hidden">
          <div class="small fw-semibold text-truncate">{{ auth()->user()->name }}</div>
          <div class="text-muted text-capitalize text-truncate" style="font-size: 11px;">
            {{ auth()->user()->role }} · {{ auth()->user()->title }}
          </div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Mobile Offcanvas Sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNavOffcanvas">
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title fw-bold">TaskFlow</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-1">
      <a href="{{ route('dashboard') }}" class="nav-link tf-nav-link">Dashboard</a>
      <a href="{{ route('kanban.index') }}" class="nav-link tf-nav-link">Tasks (Kanban)</a>
      <a href="{{ route('projects.index') }}" class="nav-link tf-nav-link">Projects</a>
      <a href="{{ route('deadlines.index') }}" class="nav-link tf-nav-link">Deadlines</a>
      <a href="{{ route('team.index') }}" class="nav-link tf-nav-link">Team Members</a>
      <a href="{{ route('notifications.index') }}" class="nav-link tf-nav-link">Notifications ({{ $unreadCount }})</a>
      @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.index') }}" class="nav-link tf-nav-link">Admin Console</a>
      @endif
      <a href="{{ route('settings.index') }}" class="nav-link tf-nav-link">Settings</a>
    </div>
  </div>

  <!-- Main Column -->
  <div class="flex-grow-1 d-flex flex-column min-w-0">
    <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between gap-3">
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavOffcanvas">
          <i class="bi bi-list"></i>
        </button>
        <div>
          <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Workspace')</h1>
          <p class="text-muted small mb-0 d-none d-sm-block">@yield('page_subtitle')</p>
        </div>
      </div>

      <div class="d-flex align-items-center gap-3">
        <!-- Notifications Dropdown -->
        <div class="dropdown">
          <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell"></i>
            @if($unreadCount > 0)
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger tabular-nums">
                {{ $unreadCount }}
              </span>
            @endif
          </button>
          <div class="dropdown-menu dropdown-menu-end p-0 shadow" style="width: 320px;">
            <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
              <strong class="small">Notifications</strong>
              <a href="{{ route('notifications.index') }}" class="small text-decoration-none">View all</a>
            </div>
            <div class="list-group list-group-flush">
              @forelse($recentNotifications as $notif)
                <div class="list-group-item {{ $notif->is_read ? '' : 'bg-light' }}">
                  <div class="small fw-semibold">{{ $notif->title }}</div>
                  <div class="text-muted" style="font-size: 12px;">{{ $notif->message }}</div>
                </div>
              @empty
                <div class="p-3 text-center text-muted small">No notifications yet.</div>
              @endforelse
            </div>
          </div>
        </div>

        <!-- User Dropdown -->
        <div class="dropdown">
          <button class="btn btn-light border d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
            <span class="tf-avatar-sm">{{ auth()->user()->initials() }}</span>
            <span class="d-none d-md-inline small fw-semibold">{{ auth()->user()->name }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item small" href="{{ route('settings.index') }}">Profile Settings</a></li>
            @if(auth()->user()->role === 'admin')
              <li><a class="dropdown-item small" href="{{ route('admin.index') }}">Admin Console</a></li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item small text-danger">Sign Out</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <main class="p-3 p-lg-4 flex-grow-1">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger small" role="alert">
          <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/taskflow.js') }}"></script>
</body>
</html>
