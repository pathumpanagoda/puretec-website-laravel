@extends('layouts.app')

@section('title', 'Our Products')
@section('description', "Explore Puretec's premium software solutions and hardware offerings.")

@section('content')
<div class="listing-page">
  <section class="listing-hero">
    <div class="container">
      <div class="section-header centered animate-on-scroll">
        <div class="section-eyebrow-tag">Solutions Catalog</div>
        <div class="section-header-line"></div>
        <h1 class="section-header-title">Our Products</h1>
        <p class="section-header-subtitle">
          Explore our suite of premium software solutions and hardware products designed to elevate your business.
        </p>
      </div>
    </div>
  </section>

  <section class="listing-body surface-light">
    <div class="container">
      @if($categories->count() > 1)
      <div class="listing-filters animate-on-scroll stagger-1">
        @foreach($categories as $cat)
          <a href="{{ route('products.index', ['category' => $cat]) }}" class="filter-btn {{ $currentCategory === $cat ? 'active' : '' }}">
            {{ $cat }}
          </a>
        @endforeach
      </div>
      @endif
    @if($filteredProducts->isEmpty())
      <div class="listing-empty animate-on-scroll scale-in">
        <i class="fas fa-box-open listing-empty-icon"></i>
        <h3>No products found</h3>
        <p>Check back later or explore other categories.</p>
      </div>
    @else
      <div class="listing-grid">
        @foreach($filteredProducts as $index => $product)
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
            <p class="product-card-description">{{ \Illuminate\Support\Str::limit($product->description, 120) }}</p>

            <div class="product-card-price-row">
              <span class="product-card-price">{{ $product->price ?: 'Contact for price' }}</span>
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
    @endif
    </div>
  </section>
</div>
@endsection
