// ============================================
// PURETEC - Scroll Animations
// Intersection Observer for scroll-triggered animations
// ============================================

(function() {
  'use strict';

  // ====== INTERSECTION OBSERVER FOR SCROLL ANIMATIONS ======
  function initScrollAnimations() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    if (!elements.length) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animated');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    });

    elements.forEach(el => observer.observe(el));
  }

  // ====== ANIMATED COUNTERS ======
  function initCounters() {
    const counters = document.querySelectorAll('.stat-number[data-target]');
    if (!counters.length) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
  }

  function animateCounter(element) {
    const target = parseInt(element.getAttribute('data-target'));
    const suffix = element.getAttribute('data-suffix') || '';
    const prefix = element.getAttribute('data-prefix') || '';
    const duration = 2000;
    const steps = 60;
    const stepDuration = duration / steps;
    let current = 0;
    const increment = target / steps;

    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      element.textContent = prefix + Math.floor(current) + suffix;
    }, stepDuration);
  }

  // ====== SECTION HEADER LINE ANIMATION ======
  function initSectionHeaders() {
    const lines = document.querySelectorAll('.section-header-line');
    if (!lines.length) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.animation = 'lineExpand 0.8s ease-out forwards';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    lines.forEach(line => observer.observe(line));
  }

  // Add keyframes dynamically
  const style = document.createElement('style');
  style.textContent = `
    @keyframes lineExpand {
      from { transform: scaleX(0); }
      to { transform: scaleX(1); }
    }
  `;
  document.head.appendChild(style);

  // ====== SMOOTH INERTIAL MOMENTUM SCROLL ======
  function initSmoothMomentumScroll() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let currentY = window.scrollY;
    let targetY = window.scrollY;
    let rafId = null;
    let isDriverScrolling = false;

    function getMaxScroll() {
      return Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    }

    function canScrollInner(el, deltaY) {
      let node = el;
      while (node && node !== document.body && node !== document.documentElement) {
        if (node.tagName === 'TEXTAREA' || node.tagName === 'SELECT') return true;
        const style = window.getComputedStyle(node);
        const overflowY = style.overflowY;
        if ((overflowY === 'auto' || overflowY === 'scroll') && node.scrollHeight > node.clientHeight) {
          const atTop = node.scrollTop <= 0 && deltaY < 0;
          const atBottom = node.scrollTop + node.clientHeight >= node.scrollHeight - 1 && deltaY > 0;
          if (!atTop && !atBottom) return true;
        }
        node = node.parentElement;
      }
      return false;
    }

    function tick() {
      const diff = targetY - currentY;
      if (Math.abs(diff) < 0.45) {
        currentY = targetY;
        isDriverScrolling = true;
        window.scrollTo({ top: currentY, behavior: 'instant' });
        isDriverScrolling = false;
        rafId = null;
        return;
      }

      currentY += diff * 0.1;
      isDriverScrolling = true;
      window.scrollTo({ top: currentY, behavior: 'instant' });
      isDriverScrolling = false;
      rafId = requestAnimationFrame(tick);
    }

    function startAnimation() {
      if (!rafId) {
        rafId = requestAnimationFrame(tick);
      }
    }

    window.puretecScrollTo = function (y) {
      targetY = Math.max(0, Math.min(getMaxScroll(), y));
      startAnimation();
    };

    window.addEventListener('wheel', (e) => {
      if (e.ctrlKey || e.metaKey || e.defaultPrevented) return;
      if (document.body.style.overflow === 'hidden') return;
      if (canScrollInner(e.target, e.deltaY)) return;

      e.preventDefault();

      let delta = e.deltaY;
      if (e.deltaMode === 1) delta *= 36;
      else if (e.deltaMode === 2) delta *= window.innerHeight;

      if (!rafId) {
        currentY = window.scrollY;
        targetY = window.scrollY;
      }

      targetY = Math.max(0, Math.min(getMaxScroll(), targetY + delta * 1.18));
      startAnimation();
    }, { passive: false });

    window.addEventListener('scroll', () => {
      if (!isDriverScrolling) {
        currentY = window.scrollY;
        if (!rafId) {
          targetY = window.scrollY;
        }
      }
    }, { passive: true });
  }

  // ====== INIT ======
  document.addEventListener('DOMContentLoaded', () => {
    initSmoothMomentumScroll();
    initScrollAnimations();
    initCounters();
    initSectionHeaders();
  });

})();
