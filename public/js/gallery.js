// ============================================
// PURETEC - Image Gallery with Lightbox
// Port from product/[id]/page.tsx gallery
// ============================================

(function() {
  'use strict';

  function initGallery() {
    const containers = document.querySelectorAll('[data-gallery]');
    containers.forEach(container => setupGallery(container));
  }

  function setupGallery(container) {
    const images = JSON.parse(container.getAttribute('data-gallery-images') || '[]');
    if (!images.length) return;

    let currentIndex = 0;
    let isAutoPlay = true;
    let isPaused = false;
    let autoPlayInterval = null;

    const mainImage = container.querySelector('.gallery-image');
    const counter = container.querySelector('.gallery-counter');
    const dots = container.querySelector('.gallery-dots');
    const thumbs = container.querySelector('.gallery-thumbnails');
    const prevBtn = container.querySelector('.gallery-nav-btn.prev');
    const nextBtn = container.querySelector('.gallery-nav-btn.next');
    const autoPlayBtn = container.querySelector('.gallery-autoplay-btn');
    const fullscreenBtn = container.querySelector('.gallery-fullscreen-btn');

    function updateSlide(index) {
      if (index < 0) index = images.length - 1;
      if (index >= images.length) index = 0;
      currentIndex = index;

      // Update main image with fade
      if (mainImage) {
        mainImage.style.opacity = '0';
        mainImage.style.transform = 'scale(0.95)';
        setTimeout(() => {
          mainImage.src = images[currentIndex];
          mainImage.style.opacity = '1';
          mainImage.style.transform = 'scale(1)';
        }, 150);
      }

      // Update counter
      if (counter) counter.textContent = `${currentIndex + 1} / ${images.length}`;

      // Update dots
      if (dots) {
        dots.querySelectorAll('.gallery-dot').forEach((dot, i) => {
          dot.classList.toggle('active', i === currentIndex);
        });
      }

      // Update thumbnails
      if (thumbs) {
        thumbs.querySelectorAll('.gallery-thumb').forEach((thumb, i) => {
          thumb.classList.toggle('active', i === currentIndex);
        });
      }

      // Update lightbox if open
      updateLightbox();
    }

    function goNext() { updateSlide(currentIndex + 1); }
    function goPrev() { updateSlide(currentIndex - 1); }

    // Navigation buttons
    if (prevBtn) prevBtn.addEventListener('click', goPrev);
    if (nextBtn) nextBtn.addEventListener('click', goNext);

    // Dot clicks
    if (dots) {
      dots.querySelectorAll('.gallery-dot').forEach((dot, i) => {
        dot.addEventListener('click', () => updateSlide(i));
      });
    }

    // Thumbnail clicks
    if (thumbs) {
      thumbs.querySelectorAll('.gallery-thumb').forEach((thumb, i) => {
        thumb.addEventListener('click', () => updateSlide(i));
      });
    }

    // Auto-play
    function startAutoPlay() {
      stopAutoPlay();
      if (isAutoPlay && !isPaused && images.length > 1) {
        autoPlayInterval = setInterval(goNext, 4000);
      }
    }

    function stopAutoPlay() {
      if (autoPlayInterval) {
        clearInterval(autoPlayInterval);
        autoPlayInterval = null;
      }
    }

    if (autoPlayBtn) {
      autoPlayBtn.addEventListener('click', () => {
        isAutoPlay = !isAutoPlay;
        autoPlayBtn.classList.toggle('active', isAutoPlay);
        autoPlayBtn.querySelector('i').className = isAutoPlay ? 'fas fa-pause' : 'fas fa-play';
        if (isAutoPlay) startAutoPlay();
        else stopAutoPlay();
      });
    }

    // Pause on hover
    const galleryContainer = container.querySelector('.gallery-container');
    if (galleryContainer) {
      galleryContainer.addEventListener('mouseenter', () => { isPaused = true; stopAutoPlay(); });
      galleryContainer.addEventListener('mouseleave', () => { isPaused = false; startAutoPlay(); });
    }

    // Fullscreen / Lightbox
    const lightbox = document.querySelector('.lightbox-overlay');
    const lightboxImage = lightbox ? lightbox.querySelector('.gallery-image') : null;
    const lightboxClose = lightbox ? lightbox.querySelector('.lightbox-close') : null;
    const lightboxCounter = lightbox ? lightbox.querySelector('.gallery-counter') : null;
    const lightboxDots = lightbox ? lightbox.querySelector('.gallery-dots') : null;
    const lightboxPrev = lightbox ? lightbox.querySelector('.gallery-nav-btn.prev') : null;
    const lightboxNext = lightbox ? lightbox.querySelector('.gallery-nav-btn.next') : null;
    const lightboxThumbs = lightbox ? lightbox.querySelector('.gallery-thumbnails') : null;

    function updateLightbox() {
      if (!lightbox || !lightbox.classList.contains('show')) return;
      if (lightboxImage) { lightboxImage.src = images[currentIndex]; }
      if (lightboxCounter) lightboxCounter.textContent = `${currentIndex + 1} / ${images.length}`;
      if (lightboxDots) {
        lightboxDots.querySelectorAll('.gallery-dot').forEach((dot, i) => {
          dot.classList.toggle('active', i === currentIndex);
        });
      }
      if (lightboxThumbs) {
        lightboxThumbs.querySelectorAll('.gallery-thumb').forEach((thumb, i) => {
          thumb.classList.toggle('active', i === currentIndex);
        });
      }
    }

    function openLightbox() {
      if (!lightbox) return;
      lightbox.classList.add('show');
      document.body.style.overflow = 'hidden';
      updateLightbox();
    }

    function closeLightbox() {
      if (!lightbox) return;
      lightbox.classList.remove('show');
      document.body.style.overflow = '';
    }

    if (fullscreenBtn) fullscreenBtn.addEventListener('click', openLightbox);
    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightbox) {
      lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });
    }

    if (lightboxPrev) lightboxPrev.addEventListener('click', (e) => { e.stopPropagation(); goPrev(); });
    if (lightboxNext) lightboxNext.addEventListener('click', (e) => { e.stopPropagation(); goNext(); });

    if (lightboxDots) {
      lightboxDots.querySelectorAll('.gallery-dot').forEach((dot, i) => {
        dot.addEventListener('click', (e) => { e.stopPropagation(); updateSlide(i); });
      });
    }
    if (lightboxThumbs) {
      lightboxThumbs.querySelectorAll('.gallery-thumb').forEach((thumb, i) => {
        thumb.addEventListener('click', (e) => { e.stopPropagation(); updateSlide(i); });
      });
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') goNext();
      else if (e.key === 'ArrowLeft') goPrev();
      else if (e.key === 'Escape') closeLightbox();
    });

    // Start
    startAutoPlay();
  }

  document.addEventListener('DOMContentLoaded', initGallery);

})();
