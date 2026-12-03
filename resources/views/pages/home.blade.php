@extends('layouts.app')

@section('title', 'Home')
@section('description', 'Puretec delivers cutting-edge custom software development, web applications, and IT solutions in Sri Lanka.')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <canvas id="hero-canvas" class="hero-canvas" aria-hidden="true"></canvas>
  <div class="hero-grid-overlay" aria-hidden="true"></div>
  <div class="hero-orbital-ring" aria-hidden="true"></div>
  <div class="hero-gradient-overlay" aria-hidden="true"></div>
  <div class="hero-noise-overlay" aria-hidden="true"></div>
  <div class="hero-logo-glow" aria-hidden="true"></div>

  <div class="hero-content">
    <div class="hero-eyebrow animate-on-scroll">
      <span class="hero-eyebrow-rule" aria-hidden="true"></span>
      <span>Enterprise Software &amp; Digital Solutions</span>
      <span class="hero-eyebrow-rule hero-eyebrow-rule-right" aria-hidden="true"></span>
    </div>

    <div class="hero-cover-logo-wrapper animate-on-scroll stagger-1">
      <img src="{{ asset('assets/primary-logo.png') }}" alt="Puretec — The Art of Refined Technology" class="hero-cover-logo">
    </div>

    <p class="hero-description animate-on-scroll stagger-2">
      Empowering businesses with custom software development, modern web solutions, and result-driven digital marketing.
      We craft innovative technology that accelerates growth, strengthens your brand, and delivers measurable success.
    </p>

    <div class="hero-cta animate-on-scroll stagger-3">
      <a href="{{ route('products.index') }}" class="btn btn-gold hero-cta-btn">
        <span>Explore Products</span>
        <i class="fas fa-arrow-right"></i>
      </a>
      <a href="{{ route('contact.index') }}" class="btn btn-outline hero-cta-btn">
        <span>Start a Project</span>
        <i class="fas fa-paper-plane"></i>
      </a>
    </div>

    <div class="hero-pillars animate-on-scroll stagger-4">
      <span class="hero-pillar"><i class="fas fa-code"></i> Custom Software</span>
      <span class="hero-pillar"><i class="fas fa-cash-register"></i> Cloud &amp; Offline POS</span>
      <span class="hero-pillar"><i class="fas fa-globe"></i> Web Platforms</span>
      <span class="hero-pillar"><i class="fas fa-chart-line"></i> Digital Growth</span>
    </div>
  </div>

  <a href="#capabilities" class="hero-scroll-cue" aria-label="Scroll to explore">
    <div class="hero-scroll-mouse">
      <span class="hero-scroll-wheel"></span>
    </div>
    <span>Explore</span>
  </a>
</section>

<!-- Capabilities Bento Section -->
<section class="capabilities-section surface-light" id="capabilities">
  <div class="container">
    <div class="section-header centered animate-on-scroll">
      <div class="section-eyebrow-tag">What We Engineer</div>
      <div class="section-header-line"></div>
      <h2 class="section-header-title">Technology Built With Precision</h2>
      <p class="section-header-subtitle">
        End-to-end digital craftsmanship designed for reliability, speed, and unmistakable brand presence.
      </p>
    </div>

    <div class="bento-grid">
      <div class="bento-card bento-card-wide animate-on-scroll">
        <div class="bento-card-header">
          <div class="bento-icon"><i class="fas fa-laptop-code"></i></div>
          <span class="bento-tag">Core Engineering</span>
        </div>
        <h3 class="bento-title">Custom Software &amp; Web Platforms</h3>
        <p class="bento-text">
          Bespoke web applications, enterprise portals, and API ecosystems engineered from the ground up for security, maintainability, and effortless scale.
        </p>
        <div class="bento-chips">
          <span>Full-Stack Web</span>
          <span>Cloud APIs</span>
          <span>Admin Portals</span>
          <span>Automation</span>
        </div>
      </div>

      <div class="bento-card animate-on-scroll stagger-1">
        <div class="bento-card-header">
          <div class="bento-icon"><i class="fas fa-store"></i></div>
          <span class="bento-tag">Retail Tech</span>
        </div>
        <h3 class="bento-title">Smart POS Systems</h3>
        <p class="bento-text">
          Fast billing, real-time inventory control, and multi-branch reporting across online, offline, and mobile POS environments.
        </p>
      </div>

      <div class="bento-card animate-on-scroll stagger-2">
        <div class="bento-card-header">
          <div class="bento-icon"><i class="fas fa-bullhorn"></i></div>
          <span class="bento-tag">Growth</span>
        </div>
        <h3 class="bento-title">Digital Marketing &amp; Brand</h3>
        <p class="bento-text">
          Strategic SEO, Meta &amp; Google Ads, motion graphics, and conversion-focused campaigns that turn attention into revenue.
        </p>
      </div>

      <div class="bento-card bento-card-wide bento-card-accent animate-on-scroll stagger-3">
        <div class="bento-card-split">
          <div>
            <div class="bento-card-header">
              <div class="bento-icon"><i class="fas fa-gift"></i></div>
              <span class="bento-tag">Community</span>
            </div>
            <h3 class="bento-title">Complimentary Digital Tools &amp; Services</h3>
            <p class="bento-text">
              Explore our free utility tools and starter IT solutions built to help businesses launch and modernize faster.
            </p>
          </div>
          <a href="{{ route('free-services.index') }}" class="btn btn-outline bento-action-btn">
            <span>Browse Free Services</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Partners Section -->
@if($partners->isNotEmpty())
<section class="partners-section surface-light-alt" id="partners">
  <div class="partners-bg-glow"></div>
  <div class="partners-bg-grid"></div>

  <div class="container">
    <div class="section-header centered animate-on-scroll">
      <div class="section-eyebrow-tag">Our Partners</div>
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
        <div class="stat-icon"><i class="fas fa-rocket"></i></div>
        <div class="stat-number" data-target="100" data-prefix="" data-suffix="+">0</div>
        <div class="stat-label">Projects Delivered</div>
      </div>
      <div class="stat-item animate-on-scroll scale-in stagger-1">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-number" data-target="50" data-prefix="" data-suffix="+">0</div>
        <div class="stat-label">Happy Clients</div>
      </div>
      <div class="stat-item animate-on-scroll scale-in stagger-2">
        <div class="stat-icon"><i class="fas fa-star"></i></div>
        <div class="stat-number" data-target="5" data-prefix="" data-suffix="★">0</div>
        <div class="stat-label">Star Rating</div>
      </div>
      <div class="stat-item animate-on-scroll scale-in stagger-3">
        <div class="stat-icon"><i class="fas fa-headset"></i></div>
        <div class="stat-number" data-target="24" data-prefix="" data-suffix="/7">0</div>
        <div class="stat-label">Dedicated Support</div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products Section -->
@if($products->isNotEmpty())
  <section class="home-products-band surface-light">
    <div class="container home-products-section">
    <div class="section-header centered animate-on-scroll">
      <div class="section-eyebrow-tag">Flagship Solutions</div>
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
            <p class="product-card-description">{{ \Illuminate\Support\Str::limit($product->description, 110) }}</p>

            <div class="product-card-price-row">
              <span class="product-card-price">{{ $product->price ?: 'Contact for price' }}</span>
              <span class="product-card-meta-pill">Ready to Deploy</span>
            </div>
          </div>

          <div class="product-card-action-row">
            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline" style="width: 100%; text-align: center;">
              <span>View Details</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          </div>
          <div class="product-card-border-glow"></div>
        </div>
      @endforeach
    </div>

    <div style="text-align: center; margin-top: var(--space-3xl);">
      <a href="{{ route('products.index') }}" class="btn btn-gold">
        <span>View All Products</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
    </div>
  </section>
@endif

<!-- About Section -->
<section class="home-about-section surface-light-alt">
  <div class="container">
    <div class="about-grid">
      <div class="about-content animate-on-scroll from-left">
        <div class="section-header">
          <div class="section-eyebrow-tag">The Puretec Standard</div>
          <div class="section-header-line"></div>
          <h2 class="section-header-title">Why Choose Puretec?</h2>
        </div>

        <p class="about-text">
          At Puretec, we don't just write code; we engineer digital experiences that drive growth.
          Our commitment to quality, security, and performance ensures your business stays ahead of the curve.
        </p>

        <div class="about-features">
          <div class="about-feature-card">
            <span class="about-feature-icon"><i class="fas fa-shield-alt"></i></span>
            <div>
              <strong>Enterprise Security</strong>
              <span>Hardened data &amp; access control</span>
            </div>
          </div>
          <div class="about-feature-card">
            <span class="about-feature-icon"><i class="fas fa-layer-group"></i></span>
            <div>
              <strong>Custom Architecture</strong>
              <span>Tailored to your workflows</span>
            </div>
          </div>
          <div class="about-feature-card">
            <span class="about-feature-icon"><i class="fas fa-plug"></i></span>
            <div>
              <strong>Seamless Integrations</strong>
              <span>Connected APIs &amp; hardware</span>
            </div>
          </div>
          <div class="about-feature-card">
            <span class="about-feature-icon"><i class="fas fa-chart-area"></i></span>
            <div>
              <strong>Scalable Solutions</strong>
              <span>Built to grow with demand</span>
            </div>
          </div>
          <div class="about-feature-card">
            <span class="about-feature-icon"><i class="fas fa-microchip"></i></span>
            <div>
              <strong>Modern Tech Stack</strong>
              <span>Fast, resilient frameworks</span>
            </div>
          </div>
          <div class="about-feature-card">
            <span class="about-feature-icon"><i class="fas fa-life-ring"></i></span>
            <div>
              <strong>Dedicated Support</strong>
              <span>Responsive team on standby</span>
            </div>
          </div>
        </div>
      </div>

      <div class="about-showcase-wrapper animate-on-scroll from-right">
        <div class="about-showcase-card surface-dark-panel">
          <div class="about-showcase-grid-bg" aria-hidden="true"></div>
          <div class="about-showcase-ring" aria-hidden="true"></div>
          <div class="about-showcase-ring about-showcase-ring-inner" aria-hidden="true"></div>

          <div class="about-showcase-badge-top">
            <span class="footer-status-dot"></span>
            <span>Puretec Engineering Studio</span>
          </div>

          <div class="about-showcase-center">
            <img src="{{ asset('assets/primary-logo.png') }}" alt="About Puretec" class="about-showcase-logo">
          </div>

          <div class="about-showcase-metrics">
            <div class="about-metric-pill">
              <i class="fas fa-bolt"></i>
              <span>High Performance</span>
            </div>
            <div class="about-metric-pill">
              <i class="fas fa-lock"></i>
              <span>99.9% Reliability</span>
            </div>
            <div class="about-metric-pill">
              <i class="fas fa-gem"></i>
              <span>Refined UX</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Client Testimonials Preview -->
@if(isset($feedbacks) && $feedbacks->isNotEmpty())
<section class="home-testimonials-section surface-light">
  <div class="container">
    <div class="section-header centered animate-on-scroll">
      <div class="section-eyebrow-tag">Client Voices</div>
      <div class="section-header-line"></div>
      <h2 class="section-header-title">What Our Clients Say</h2>
      <p class="section-header-subtitle">Real outcomes and experiences shared by businesses powered by Puretec.</p>
    </div>

    <div class="listing-grid">
      @foreach($feedbacks as $index => $feedback)
        <div class="feedback-card animate-on-scroll stagger-{{ ($index % 4) + 1 }}">
          <div class="feedback-card-quote">&ldquo;</div>
          <p class="feedback-card-text">{{ \Illuminate\Support\Str::limit($feedback->feedback, 180) }}</p>

          <div class="feedback-card-stars">
            {!! star_rating_html($feedback->rating) !!}
          </div>

          <div class="feedback-card-customer">
            <div class="feedback-card-avatar">
              @if($feedback->imageUrl)
                <img src="{{ asset($feedback->imageUrl) }}" alt="{{ $feedback->customerName }}">
              @else
                <span class="feedback-card-avatar-initial">{{ strtoupper(substr($feedback->customerName, 0, 1)) }}</span>
              @endif
            </div>
            <div class="feedback-card-customer-info">
              <span class="feedback-card-customer-name">{{ $feedback->customerName }}</span>
              @if($feedback->company)
                <span class="feedback-card-company">{{ $feedback->company }}</span>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div style="text-align: center; margin-top: var(--space-3xl);">
      <a href="{{ route('feedbacks.index') }}" class="btn btn-outline">
        <span>Read All Feedbacks</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>
@endif

<!-- CTA Section -->
<section class="cta-section">
  <div class="container">
    <div class="cta-banner-card animate-on-scroll scale-in">
      <div class="cta-banner-glow" aria-hidden="true"></div>
      <div class="cta-content">
        <div class="section-eyebrow-tag">Let's Build Together</div>
        <h2 class="cta-title">Ready to transform your business?</h2>
        <p class="cta-description">
          Let's collaborate to build something extraordinary. Our team of experts is ready
          to turn your vision into reality with state-of-the-art technology solutions.
        </p>
        <div class="cta-buttons">
          <a href="{{ route('contact.index') }}" class="btn btn-gold">
            <span>Get in Touch</span>
            <i class="fas fa-arrow-right"></i>
          </a>
          <a href="{{ route('free-services.index') }}" class="btn btn-outline">
            <span>Explore Free Services</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/hero.js') }}?v=2.4"></script>
@endpush
