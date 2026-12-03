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

  // ====== INIT ======
  document.addEventListener('DOMContentLoaded', () => {
    initScrollAnimations();
    initCounters();
    initSectionHeaders();
  });

})();
