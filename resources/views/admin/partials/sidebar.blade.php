<!-- Admin Sidebar -->
<aside class="admin-sidebar" id="admin-sidebar">
  <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
    <img src="{{ asset('assets/logo.png') }}" alt="Puretec" class="admin-sidebar-logo">
    <div>
      <span class="admin-sidebar-brand-name">PURETEC</span>
      <span class="admin-sidebar-brand-sub">Admin Portal</span>
    </div>
  </a>

  <nav class="admin-sidebar-nav">
    <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="{{ route('admin.products.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
      <i class="fas fa-box"></i> Products
    </a>

    <a href="{{ route('admin.free-services.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.free-services.*') ? 'active' : '' }}">
      <i class="fas fa-bolt"></i> Free Services
    </a>

    <a href="{{ route('admin.reviews.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
      <i class="fas fa-star-half-alt"></i> Product Reviews
    </a>

    <a href="{{ route('admin.partners.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
      <i class="fas fa-handshake"></i> Partners
    </a>

    <a href="{{ route('admin.feedbacks.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.feedbacks.*') ? 'active' : '' }}">
      <i class="fas fa-comments"></i> Feedbacks
    </a>

    <a href="{{ route('admin.messages.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
      <i class="fas fa-envelope"></i> Messages
      @if(($unreadCount ?? 0) > 0)
        <span class="admin-msg-badge">{{ $unreadCount }}</span>
      @endif
    </a>
  </nav>

  <div class="admin-sidebar-footer">
    <a href="{{ route('home') }}" target="_blank" class="admin-sidebar-view-site">
      <i class="fas fa-external-link-alt"></i> View Site
    </a>
    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
      @csrf
      <button type="submit" class="admin-sidebar-logout" style="width: 100%;">
        <i class="fas fa-sign-out-alt"></i> Logout
      </button>
    </form>
  </div>
</aside>

<style>
@media (max-width: 900px) {
  .admin-sidebar-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 99;
    display: none;
  }
  .admin-sidebar-overlay.show { display: block; }
}
</style>

<div class="admin-sidebar-overlay" id="admin-overlay"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('admin-menu-toggle');
  const sidebar = document.getElementById('admin-sidebar');
  const overlay = document.getElementById('admin-overlay');

  if (toggleBtn && sidebar && overlay) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.add('open');
      overlay.classList.add('show');
      document.body.style.overflow = 'hidden';
    });

    overlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
      overlay.classList.remove('show');
      document.body.style.overflow = '';
    });
  }
});
</script>
