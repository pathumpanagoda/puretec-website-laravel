<!-- Navbar -->
<nav class="navbar" id="navbar">
  <div class="navbar-container">
    <!-- Brand -->
    <a href="{{ route('home') }}" class="navbar-brand">
      <div class="navbar-logo-wrapper">
        <img src="{{ asset('assets/logo.png') }}" alt="Puretec" class="navbar-logo">
      </div>
      <div class="navbar-brand-divider"></div>
      <div class="navbar-brand-text">
        <span class="navbar-brand-name"><span class="brand-pure">PURE</span><span class="brand-tec">TEC</span></span>
        <span class="navbar-brand-tagline">Refined Technology</span>
      </div>
    </a>

    <!-- Desktop Navigation -->
    <div class="navbar-desktop-nav">
      <a href="{{ route('home') }}" class="navbar-link {{ request()->routeIs('home') ? 'active' : '' }}">
        Home
        <span class="underline"></span>
      </a>
      <a href="{{ route('products.index') }}" class="navbar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
        Products
        <span class="underline"></span>
      </a>
      <a href="{{ route('free-services.index') }}" class="navbar-link {{ request()->routeIs('free-services.*') ? 'active' : '' }}">
        Free Services
        <span class="underline"></span>
      </a>
      <a href="{{ route('feedbacks.index') }}" class="navbar-link {{ request()->routeIs('feedbacks.*') ? 'active' : '' }}">
        Feedbacks
        <span class="underline"></span>
      </a>
      <a href="{{ route('contact.index') }}" class="navbar-link {{ request()->routeIs('contact.*') ? 'active' : '' }}">
        Contact
        <span class="underline"></span>
      </a>

      <div class="navbar-divider"></div>

      <!-- Theme Toggle -->
      <button class="theme-toggle" aria-label="Toggle theme" data-active="false">
        <div class="theme-toggle-thumb">
          <span class="theme-toggle-icon">🌙</span>
        </div>
      </button>

      <a href="{{ route('contact.index') }}" class="navbar-cta-btn">
        <span>Start Project</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>

    <!-- Mobile Controls -->
    <div class="navbar-mobile-controls">
      <button class="theme-toggle" aria-label="Toggle theme" data-active="false">
        <div class="theme-toggle-thumb">
          <span class="theme-toggle-icon">🌙</span>
        </div>
      </button>
      <button class="navbar-hamburger" aria-label="Open menu">
        <i class="fas fa-bars" style="font-size: 1.2rem;"></i>
      </button>
    </div>
  </div>
</nav>

<!-- Mobile Overlay -->
<div class="navbar-overlay"></div>

<!-- Mobile Drawer -->
<div class="navbar-drawer">
  <div class="navbar-drawer-header">
    <div class="navbar-drawer-brand">
      <img src="{{ asset('assets/logo.png') }}" alt="Puretec" class="navbar-logo">
      <span class="navbar-brand-name"><span class="brand-pure">PURE</span><span class="brand-tec">TEC</span></span>
    </div>
    <button class="navbar-close-btn" aria-label="Close menu">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <div class="navbar-drawer-links">
    <a href="{{ route('home') }}" class="navbar-drawer-link {{ request()->routeIs('home') ? 'active' : '' }}">
      <i class="fas fa-home"></i> Home
    </a>
    <a href="{{ route('products.index') }}" class="navbar-drawer-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
      <i class="fas fa-box"></i> Products
    </a>
    <a href="{{ route('free-services.index') }}" class="navbar-drawer-link {{ request()->routeIs('free-services.*') ? 'active' : '' }}">
      <i class="fas fa-bolt"></i> Free Services
    </a>
    <a href="{{ route('feedbacks.index') }}" class="navbar-drawer-link {{ request()->routeIs('feedbacks.*') ? 'active' : '' }}">
      <i class="fas fa-comments"></i> Feedbacks
    </a>
    <a href="{{ route('contact.index') }}" class="navbar-drawer-link {{ request()->routeIs('contact.*') ? 'active' : '' }}">
      <i class="fas fa-envelope"></i> Contact
    </a>
  </div>

  <div class="navbar-drawer-footer">
    <a href="{{ route('contact.index') }}" class="btn btn-gold" style="width: 100%; margin-bottom: 1rem;">
      Start a Project <i class="fas fa-arrow-right"></i>
    </a>
    <p class="navbar-drawer-tagline">The Art of Refined Technology</p>
  </div>
</div>
