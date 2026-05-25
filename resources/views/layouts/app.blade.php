<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('meta_desc', 'ChipsBrow — Premium Brownies & Cookies homemade.')">
  <title>@yield('title', 'ChipsBrow')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
</head>
<body>
  @include('partials.navbar')
  @yield('content')
  @include('partials.footer')

  <script src="{{ asset('js/app.js') }}"></script>
  @if(session('success'))
  <script>document.addEventListener('DOMContentLoaded',function(){showToast("{{ session('success') }}")})</script>
  @endif
  @if(session('error'))
  <script>document.addEventListener('DOMContentLoaded',function(){showToast("{{ session('error') }}",4000)})</script>
  @endif
  @stack('scripts')
</body>
</html>
