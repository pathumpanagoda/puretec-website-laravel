@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="admin-page-header">
  <div style="display: flex; align-items: center; gap: 16px;">
    <button id="admin-menu-toggle" class="btn btn-ghost" style="display: none; padding: 8px;"><i class="fas fa-bars"></i></button>
    <div>
      <h1 class="admin-page-title">Dashboard</h1>
      <p style="color: var(--text-tertiary); font-size: 0.9rem;">Welcome back to the Puretec admin portal.</p>
    </div>
  </div>
</div>

<div class="admin-stats-grid">
  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fas fa-box"></i></div>
    <div class="admin-stat-info">
      <h3>{{ $stats['products'] }}</h3>
      <p>Total Products</p>
    </div>
  </div>

  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fas fa-bolt"></i></div>
    <div class="admin-stat-info">
      <h3>{{ $stats['services'] }}</h3>
      <p>Free Services</p>
    </div>
  </div>

  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fas fa-comments"></i></div>
    <div class="admin-stat-info">
      <h3>{{ $stats['feedbacks'] }}</h3>
      <p>Feedbacks</p>
    </div>
  </div>

  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fas fa-envelope"></i></div>
    <div class="admin-stat-info">
      <h3>{{ $stats['messages'] }}</h3>
      <p>New Messages</p>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="admin-form-card" style="max-width: 100%;">
  <h3 style="margin-bottom: 24px; color: var(--text-primary); font-family: var(--font-sans);">Quick Actions</h3>
  <div style="display: flex; gap: 16px; flex-wrap: wrap;">
    <a href="{{ route('admin.products.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Add Product</a>
    <a href="{{ route('admin.free-services.create') }}" class="btn btn-outline"><i class="fas fa-plus"></i> Add Service</a>
    <a href="{{ route('admin.feedbacks.create') }}" class="btn btn-outline"><i class="fas fa-plus"></i> Add Feedback</a>
  </div>
</div>
@endsection
