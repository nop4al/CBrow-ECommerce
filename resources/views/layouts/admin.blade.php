<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard — ChipsBrow')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

  <div class="admin-wrap" id="adminWrap" style="display:block;">
    <!-- Top Bar -->
    <header class="admin-topbar">
      <div class="admin-topbar-left">
        <a href="{{ route('home') }}" class="nav-logo">Chips<span>Brow</span></a>
        <span class="admin-topbar-tag">Admin</span>
      </div>
      <div class="admin-topbar-right">
        <span class="admin-topbar-user">Admin</span>
        <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="admin-logout-btn">Logout</button>
        </form>
      </div>
    </header>

    @yield('content')
  </div>

  @stack('scripts')
</body>
</html>
