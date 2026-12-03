// ============================================
// PURETEC - Main JavaScript
// Theme toggle, navbar, toast, scroll
// ============================================

(function () {
  'use strict';

  // ====== THEME TOGGLE ======
  const savedTheme = localStorage.getItem('puretec-theme') || 'dark';
  document.documentElement.setAttribute('data-theme', savedTheme);

  function initThemeToggle() {
    const toggles = document.querySelectorAll('.theme-toggle');
    toggles.forEach(toggle => {
      const isLight = document.documentElement.getAttribute('data-theme') === 'light';
      toggle.setAttribute('data-active', isLight ? 'true' : 'false');
      updateToggleIcon(toggle, isLight);

      toggle.addEventListener('click', () => {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('puretec-theme', newTheme);
        const isNowLight = newTheme === 'light';
        toggles.forEach(t => {
          t.setAttribute('data-active', isNowLight ? 'true' : 'false');
          updateToggleIcon(t, isNowLight);
        });
      });
    });
  }

  function updateToggleIcon(toggle, isLight) {
    const icon = toggle.querySelector('.theme-toggle-icon');
    if (icon) icon.textContent = isLight ? '☀️' : '🌙';
  }

  // ====== NAVBAR SCROLL ======
  function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;

    function updateNavbar() {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }

    window.addEventListener('scroll', updateNavbar, { passive: true });
    updateNavbar();
  }

  // ====== MOBILE DRAWER ======
  function initMobileDrawer() {
    const hamburger = document.querySelector('.navbar-hamburger');
    const drawer = document.querySelector('.navbar-drawer');
    const overlay = document.querySelector('.navbar-overlay');
    const closeBtn = document.querySelector('.navbar-close-btn');

    if (!hamburger || !drawer) return;

    function openDrawer() {
      drawer.classList.add('open');
      if (overlay) overlay.classList.add('show');
      document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
      drawer.classList.remove('open');
      if (overlay) overlay.classList.remove('show');
      document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', openDrawer);
    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (overlay) overlay.addEventListener('click', closeDrawer);

    // Close on link click
    drawer.querySelectorAll('.navbar-drawer-link').forEach(link => {
      link.addEventListener('click', closeDrawer);
    });
  }

  // ====== TOAST NOTIFICATIONS ======
  window.showToast = function (message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
      container = document.createElement('div');
      container.className = 'toast-container';
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
      <span class="toast-icon">${type === 'success' ? '✓' : '✕'}</span>
      <span>${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
      toast.classList.add('hiding');
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  };

  // ====== WHATSAPP TOOLTIP ======
  function initWhatsAppTooltip() {
    const tooltip = document.querySelector('.whatsapp-tooltip');
    const closeBtn = document.querySelector('.whatsapp-tooltip-close');
    const waBtn = document.querySelector('.whatsapp-button');

    if (!tooltip || !waBtn) return;

    // Show tooltip after 3 seconds
    setTimeout(() => {
      tooltip.classList.add('show');
    }, 3000);

    if (closeBtn) {
      closeBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        tooltip.classList.remove('show');
      });
    }

    // Hide on button click
    waBtn.addEventListener('click', () => {
      tooltip.classList.remove('show');
    });
  }

  // ====== SMOOTH SCROLL ======
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  // ====== PARTNERS MARQUEE (Smart: scroll only when overflowing) ======
  function initPartnersMarquee() {
    const marquee = document.getElementById('partnersMarquee');
    if (!marquee) return;

    const container = marquee.closest('.partners-marquee-container');
    const items = marquee.querySelectorAll('.partner-item');
    if (!items.length) return;

    // Wait a frame so layout is calculated
    requestAnimationFrame(() => {
      const containerWidth = container.offsetWidth;
      const marqueeWidth = marquee.scrollWidth;

      if (marqueeWidth > containerWidth) {
        // Items overflow → clone for seamless infinite scroll
        items.forEach(item => {
          const clone = item.cloneNode(true);
          clone.classList.remove('animate-on-scroll', 'scale-in');
          marquee.appendChild(clone);
        });
        marquee.classList.add('marquee-animate');
      } else {
        // Items fit → center them, no animation
        marquee.classList.add('marquee-centered');
        container.classList.add('partners-centered');
      }
    });
  }

  // ====== SCROLL PROGRESS BAR ======
  function initScrollProgress() {
    const bar = document.getElementById('scrollProgress');
    if (!bar) return;

    function updateProgress() {
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
      bar.style.width = `${pct}%`;
    }

    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  }

  // ====== CARD CURSOR SPOTLIGHT ======
  function initCardSpotlights() {
    const cards = document.querySelectorAll('.product-card, .service-card, .bento-card, .stat-item');
    if (!cards.length) return;

    cards.forEach(card => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
        card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
      });
    });
  }

  // ====== INIT ======
  document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initNavbarScroll();
    initScrollProgress();
    initMobileDrawer();
    initWhatsAppTooltip();
    initSmoothScroll();
    initPartnersMarquee();
    initCardSpotlights();
  });

})();
