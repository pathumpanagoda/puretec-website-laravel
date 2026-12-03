@extends('layouts.app')

@section('title', 'Home')
@section('description', 'Puretec delivers cutting-edge custom software development, web applications, and IT solutions in Sri Lanka.')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-gradient-overlay"></div>
  <div class="hero-noise-overlay"></div>
  <div class="hero-logo-glow"></div>

  <div class="hero-content">
    <div class="hero-eyebrow animate-on-scroll">Welcome to Puretec</div>

    <div class="hero-cover-logo-wrapper animate-on-scroll stagger-1">
      <img src="{{ asset('assets/cover-logo.svg') }}" alt="Puretec Cover Logo" class="hero-cover-logo">
    </div>

    <p class="hero-description animate-on-scroll stagger-3">
      Empowering businesses with custom software development, modern web solutions, and result-driven digital marketing.
      We craft innovative technology that accelerates growth, strengthens your brand, and delivers measurable success.
    </p>

    <div class="hero-cta animate-on-scroll stagger-4">
      <a href="{{ route('products.index') }}" class="btn btn-gold hero-cta-btn">
        Explore Products
      </a>
      <a href="{{ route('contact.index') }}" class="btn btn-outline hero-cta-btn">
        Start a Project
      </a>
    </div>
  </div>
</section>

<!-- Partners Section -->
@if($partners->isNotEmpty())
<section class="partners-section" id="partners">
  <div class="partners-bg-glow"></div>
  <div class="partners-bg-grid"></div>

  <div class="container">
    <div class="section-header centered animate-on-scroll">
      <div class="section-header-line"></div>
      <h2 class="section-header-title">Trusted By Industry Leaders</h2>
      <p class="section-header-subtitle">We're proud to collaborate with forward-thinking companies who trust us to deliver excellence.</p>
    </div>
  </div>

  <div class="partners-marquee-container">
    <div class="partners-marquee" id="partnersMarquee">
      @foreach($partners as $partner)
        <div class="partner-item animate-on-scroll scale-in">
          <div class="partner-card">
            <div class="partner-card-glow"></div>
            <div class="partner-card-inner">
              <div class="partner-logo-wrapper">
                <img src="{{ asset($partner->imageUrl) }}" alt="{{ $partner->name }}">
              </div>
              <span class="partner-name">{{ $partner->name }}</span>
            </div>
            <div class="partner-card-shine"></div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- Stats Section -->
<section class="home-stats-section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item animate-on-scroll scale-in">
        <div class="stat-number" data-target="100" data-prefix="+" data-suffix="">0</div>
        <div class="stat-label">Projects Delivered</div>
      </div>
      <div class="stat-item animate-on-scroll scale-in stagger-1">
        <div class="stat-number" data-target="50" data-prefix="+" data-suffix="">0</div>
        <div class="stat-label">Happy Clients</div>
      </div>
      <div class="stat-item animate-on-scroll scale-in stagger-2">
        <div class="stat-number" data-target="5" data-prefix="" data-suffix="*">0</div>
        <div class="stat-label">Star Rating</div>
      </div>
      <div class="stat-item animate-on-scroll scale-in stagger-3">
        <div class="stat-number" data-target="24" data-prefix="" data-suffix="/7">0</div>
        <div class="stat-label">Support</div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products Section -->
@if($products->isNotEmpty())
  <section class="container" style="padding: var(--space-5xl) var(--space-xl);">
    <div class="section-header centered animate-on-scroll">
      <div class="section-header-line"></div>
      <h2 class="section-header-title">Featured Products</h2>
      <p class="section-header-subtitle">Discover our latest premium software solutions and hardware offerings.</p>
    </div>

    <div class="listing-grid">
      @foreach($products as $index => $product)
        <div class="product-card animate-on-scroll stagger-{{ ($index % 4) + 1 }}">
          <div class="product-card-image-wrapper">
            <span class="product-card-category">{{ $product->category }}</span>
            @if($product->imageUrl)
              <img src="{{ asset($product->imageUrl) }}" alt="{{ $product->name }}" class="product-card-image">
            @else
              <div class="product-card-placeholder">
                <i class="fas fa-box product-card-placeholder-icon"></i>
              </div>
            @endif
            <div class="product-card-image-overlay"></div>
          </div>

          <div class="product-card-content">
            <h3 class="product-card-name">{{ $product->name }}</h3>
            <p class="product-card-description">{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>

            <div class="product-card-price-row">
              <span class="product-card-price">{{ $product->price ?: 'Contact for price' }}</span>
            </div>
          </div>

          <div class="product-card-action-row">
            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline" style="width: 100%; text-align: center;">View Details</a>
          </div>
          <div class="product-card-border-glow"></div>
        </div>
      @endforeach
    </div>

    <div style="text-align: center; margin-top: var(--space-3xl);">
      <a href="{{ route('products.index') }}" class="btn btn-gold">View All Products</a>
    </div>
  </section>
@endif

<!-- About Section -->
<section class="home-about-section">
  <div class="container">
    <div class="about-grid">
      <div class="about-content animate-on-scroll from-left">
        <div class="section-header">
          <div class="section-header-line"></div>
          <h2 class="section-header-title">Why Choose Puretec?</h2>
        </div>

        <p class="about-text">
          At Puretec, we don't just write code; we engineer digital experiences that drive growth.
          Our commitment to quality, security, and performance ensures your business stays ahead of the curve.
        </p>

        <div class="about-features">
          <div class="about-feature">
            <i class="fas fa-check-circle about-feature-check"></i>
            <span>Enterprise-grade Security</span>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle about-feature-check"></i>
            <span>Custom Architecture</span>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle about-feature-check"></i>
            <span>Seamless Integrations</span>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle about-feature-check"></i>
            <span>Scalable Solutions</span>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle about-feature-check"></i>
            <span>Modern Tech Stack</span>
          </div>
          <div class="about-feature">
            <i class="fas fa-check-circle about-feature-check"></i>
            <span>Dedicated Support</span>
          </div>
        </div>
      </div>

      <div class="about-image-wrapper animate-on-scroll from-right">
        <div style="background: var(--bg-tertiary); height: 400px; display: flex; align-items: center; justify-content: center;">
          <img src="{{ asset('assets/cover-logo.svg') }}" alt="About Puretec"
            style="width: 70%; max-width: 300px; opacity: 0.8; filter: drop-shadow(0 10px 20px rgba(212, 168, 67, 0.2));">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content animate-on-scroll scale-in">
      <h2 class="cta-title">Ready to transform your business?</h2>
      <p class="cta-description">
        Let's collaborate to build something extraordinary. Our team of experts is ready
        to turn your vision into reality with state-of-the-art technology solutions.
      </p>
      <div class="cta-buttons">
        <a href="{{ route('contact.index') }}" class="btn btn-gold">Get in Touch</a>
        <a href="{{ route('free-services.index') }}" class="btn btn-outline">Explore Free Services</a>
      </div>
    </div>
  </div>
</section>
@endsection
