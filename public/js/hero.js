// ============================================
// PURETEC - Hero Canvas Particle & Parallax
// Mouse-reactive golden constellation
// ============================================

(function() {
  'use strict';

  function initHeroCanvas() {
    const canvas = document.getElementById('hero-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const heroSection = canvas.closest('.hero');
    const logoWrapper = document.querySelector('.hero-cover-logo-wrapper');
    let animationId;
    let particles = [];
    let width = 0;
    let height = 0;
    const pointer = { x: null, y: null, active: false };
    const PARTICLE_COUNT = window.innerWidth < 768 ? 28 : 54;

    function resize() {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      width = canvas.offsetWidth;
      height = canvas.offsetHeight;
      canvas.width = width * dpr;
      canvas.height = height * dpr;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function createParticle() {
      return {
        x: Math.random() * width,
        y: Math.random() * height,
        size: Math.random() * 1.9 + 0.5,
        speedX: (Math.random() - 0.5) * 0.34,
        speedY: (Math.random() - 0.5) * 0.34,
        opacity: Math.random() * 0.45 + 0.14,
        pulse: Math.random() * Math.PI * 2,
      };
    }

    function initParticles() {
      particles = [];
      for (let i = 0; i < PARTICLE_COUNT; i++) {
        particles.push(createParticle());
      }
    }

    function getGoldRgb() {
      const isLight = document.documentElement.getAttribute('data-theme') === 'light';
      return isLight ? '169, 126, 31' : '226, 186, 86';
    }

    function drawParticle(p, rgb) {
      const currentOpacity = p.opacity * (0.5 + 0.5 * Math.sin(p.pulse));
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${rgb}, ${currentOpacity})`;
      ctx.fill();
    }

    function drawConnections(rgb) {
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const dx = particles[i].x - particles[j].x;
          const dy = particles[i].y - particles[j].y;
          const dist = Math.sqrt(dx * dx + dy * dy);
          if (dist < 145) {
            const opacity = (1 - dist / 145) * 0.12;
            ctx.beginPath();
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.strokeStyle = `rgba(${rgb}, ${opacity})`;
            ctx.lineWidth = 0.65;
            ctx.stroke();
          }
        }

        if (pointer.active && pointer.x !== null) {
          const pdx = particles[i].x - pointer.x;
          const pdy = particles[i].y - pointer.y;
          const pDist = Math.sqrt(pdx * pdx + pdy * pdy);
          if (pDist < 175) {
            const pOpacity = (1 - pDist / 175) * 0.24;
            ctx.beginPath();
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(pointer.x, pointer.y);
            ctx.strokeStyle = `rgba(${rgb}, ${pOpacity})`;
            ctx.lineWidth = 0.8;
            ctx.stroke();
          }
        }
      }
    }

    function animate() {
      ctx.clearRect(0, 0, width, height);
      const rgb = getGoldRgb();

      particles.forEach(p => {
        p.x += p.speedX;
        p.y += p.speedY;
        p.pulse += 0.018;

        if (p.x < 0) p.x = width;
        if (p.x > width) p.x = 0;
        if (p.y < 0) p.y = height;
        if (p.y > height) p.y = 0;

        drawParticle(p, rgb);
      });

      drawConnections(rgb);
      animationId = requestAnimationFrame(animate);
    }

    if (heroSection) {
      heroSection.addEventListener('mousemove', (e) => {
        const rect = heroSection.getBoundingClientRect();
        pointer.x = e.clientX - rect.left;
        pointer.y = e.clientY - rect.top;
        pointer.active = true;

        if (logoWrapper && window.innerWidth > 768) {
          const offsetX = ((pointer.x / rect.width) - 0.5) * 14;
          const offsetY = ((pointer.y / rect.height) - 0.5) * 10;
          logoWrapper.style.transform = `translate3d(${offsetX}px, ${offsetY}px, 0)`;
        }
      });

      heroSection.addEventListener('mouseleave', () => {
        pointer.active = false;
        if (logoWrapper) {
          logoWrapper.style.transform = 'translate3d(0, 0, 0)';
        }
      });
    }

    // Init
    resize();
    initParticles();
    animate();

    window.addEventListener('resize', () => {
      resize();
      initParticles();
    });

    window.addEventListener('beforeunload', () => {
      cancelAnimationFrame(animationId);
    });
  }

  document.addEventListener('DOMContentLoaded', initHeroCanvas);

})();
