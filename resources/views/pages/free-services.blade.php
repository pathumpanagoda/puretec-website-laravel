@extends('layouts.app')

@section('title', 'Free Services')
@section('description', "Explore Puretec's complimentary IT solutions and services designed to help you get started.")

@section('content')
<div class="listing-page">
  <section class="listing-hero">
    <div class="container">
      <div class="section-header centered animate-on-scroll">
        <div class="section-eyebrow-tag">Community &amp; Utilities</div>
        <div class="section-header-line"></div>
        <h1 class="section-header-title">Free Services</h1>
        <p class="section-header-subtitle">
          Explore our complimentary IT solutions designed to kickstart your digital journey.
        </p>
      </div>
    </div>
  </section>

  <section class="listing-body surface-light">
    <div class="container">
    @if($services->isEmpty())
      <div class="listing-empty animate-on-scroll scale-in">
        <i class="fas fa-hand-holding-heart listing-empty-icon"></i>
        <h3>No free services available right now</h3>
        <p>Check back later for updates.</p>
      </div>
    @else
      <div class="listing-grid">
        @foreach($services as $index => $service)
        <div class="service-card animate-on-scroll stagger-{{ ($index % 4) + 1 }}">
          <div class="product-card-image-wrapper">
            @if($service->hasDownload())
              <span class="product-card-category"><i class="fas fa-download"></i> Free App</span>
            @endif
            @if($service->imageUrl)
              <img src="{{ asset($service->imageUrl) }}" alt="{{ $service->title }}" class="product-card-image">
            @else
              <div class="product-card-placeholder">
                @if(filled($service->icon))
                  <span style="font-size: 3rem; opacity: 0.5;">{{ $service->icon }}</span>
                @else
                  <i class="fas fa-bolt product-card-placeholder-icon"></i>
                @endif
              </div>
            @endif
            <div class="product-card-image-overlay"></div>
          </div>

          <div class="product-card-content">
            <h3 class="product-card-name">{{ $service->title }}</h3>
            <p class="product-card-description">{{ \Illuminate\Support\Str::limit($service->description, 120) }}</p>
          </div>

          <div class="product-card-action-row" @if($service->hasDownload()) style="display: flex; gap: 10px; flex-wrap: wrap;" @endif>
            @if($service->hasDownload())
              <a
                href="{{ $service->downloadHref() }}"
                @if($service->isExternalDownload()) target="_blank" rel="noopener noreferrer" @endif
                class="btn btn-gold"
                style="flex: 1 1 120px; padding: 0.78rem 1rem; text-align: center;"
              >
                <i class="fas fa-download"></i>
                <span>Download</span>
              </a>
              <a href="{{ route('free-services.show', $service->id) }}" class="btn btn-outline" style="flex: 1 1 110px; padding: 0.78rem 1rem; text-align: center;">
                <span>Details</span>
                <i class="fas fa-arrow-right"></i>
              </a>
            @else
              <a href="{{ route('free-services.show', $service->id) }}" class="btn btn-gold" style="width: 100%; text-align: center;">
                <span>Details</span>
                <i class="fas fa-arrow-right"></i>
              </a>
            @endif
          </div>
          <div class="product-card-border-glow"></div>
        </div>
        @endforeach
      </div>
    @endif
    </div>
  </section>
</div>
@endsection
