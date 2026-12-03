<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @php
    $metaTitle = trim($__env->yieldContent('title'));
    $fullTitle = $metaTitle !== '' ? $metaTitle . ' | Puretec' : 'Puretec — The Art of Refined Technology';
  @endphp
  <title>{{ $fullTitle }}</title>
  <meta name="description" content="@yield('description', config('puretec.site_description'))">

  <!-- Open Graph -->
  <meta property="og:title" content="{{ $fullTitle }}">
  <meta property="og:description" content="@yield('description', config('puretec.site_description'))">
  <meta property="og:type" content="website">
  <meta property="og:image" content="{{ asset('assets/cover-logo.svg') }}">

  <!-- Favicon -->
  <link rel="icon" href="{{ asset('assets/logo.png') }}" type="image/png">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/globals.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages.css') }}">

  <!-- Theme init (prevent flash) -->
  <script>
    (function(){
      var t = localStorage.getItem('puretec-theme') || 'dark';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>

  <!-- Structured Data -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@type": "Organization",
    "name": "Puretec",
    "url": "{{ config('puretec.site_url') }}",
    "logo": "{{ asset('assets/logo.png') }}",
    "description": "{{ config('puretec.site_description') }}",
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "{{ config('puretec.contact.phone') }}",
      "contactType": "customer service"
    }
  }
  </script>
  @stack('styles')
</head>
<body>

  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  @include('partials.whatsapp')
  @include('partials.footer')

  <!-- Scripts -->
  <script src="{{ asset('js/main.js') }}"></script>
  <script src="{{ asset('js/animations.js') }}"></script>
  @stack('scripts')
</body>
</html>
