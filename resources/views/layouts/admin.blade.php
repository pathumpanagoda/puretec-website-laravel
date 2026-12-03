<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin') | Puretec</title>

  <link rel="icon" href="{{ asset('assets/logo.png') }}" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="stylesheet" href="{{ asset('css/globals.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <style>
    @media (max-width: 900px) {
      #admin-menu-toggle { display: block !important; }
    }
  </style>
  @stack('styles')
</head>
<body>

<div class="admin-layout">
  @include('admin.partials.sidebar')

  <main class="admin-main">
    <div class="admin-content">
      @yield('content')
    </div>
  </main>
</div>

<script src="{{ asset('js/main.js') }}"></script>
<script>
  window.adminFetch = async function(url, options = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const headers = {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      ...(options.headers || {})
    };
    return fetch(url, { ...options, headers });
  };
</script>
@stack('scripts')
</body>
</html>
