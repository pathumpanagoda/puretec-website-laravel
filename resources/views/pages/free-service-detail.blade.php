@extends('layouts.app')

@section('title', $service->title)
@section('description', \Illuminate\Support\Str::limit($service->description, 160))

@section('content')
@php
  $galleryUrls = collect($allImages)->map(fn($img) => asset($img))->values()->all();
@endphp

<div class="detail-page-shell surface-light">
<div class="detail-page animate-on-scroll">
  <a href="{{ route('free-services.index') }}" class="btn btn-ghost" style="margin-bottom: 20px;">
    <i class="fas fa-arrow-left"></i> Back to Free Services
  </a>

  <div class="detail-grid">
    <!-- Image Gallery -->
    <div class="detail-gallery-col animate-on-scroll from-left">
      @if(!empty($galleryUrls))
        <div class="gallery-container" data-gallery data-gallery-images='@json($galleryUrls)'>
          <img src="{{ $galleryUrls[0] }}" alt="{{ $service->title }}" class="gallery-image">

          @if(count($galleryUrls) > 1)
            <div class="gallery-gradient-left"></div>
            <div class="gallery-gradient-right"></div>

            <button class="gallery-nav-btn prev"><i class="fas fa-chevron-left"></i></button>
            <button class="gallery-nav-btn next"><i class="fas fa-chevron-right"></i></button>

            <div class="gallery-controls">
              <span class="gallery-counter">1 / {{ count($galleryUrls) }}</span>
              <button class="gallery-control-btn gallery-autoplay-btn active" title="Toggle Autoplay"><i class="fas fa-pause"></i></button>
              <button class="gallery-control-btn gallery-fullscreen-btn" title="View Fullscreen"><i class="fas fa-expand"></i></button>
            </div>

            <div class="gallery-dots">
              @foreach($galleryUrls as $i => $img)
                <button class="gallery-dot {{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
              @endforeach
            </div>

            <div class="gallery-thumbnails">
              @foreach($galleryUrls as $i => $img)
                <button class="gallery-thumb {{ $i === 0 ? 'active' : '' }}">
                  <img src="{{ $img }}" alt="Thumbnail {{ $i + 1 }}">
                </button>
              @endforeach
            </div>
          @endif
        </div>
      @else
        <div class="gallery-container" style="background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center; height: 400px; border-radius: 16px;">
          @if(filled($service->icon))
            <span style="font-size: 5rem; opacity: 0.3;">{{ $service->icon }}</span>
          @else
            <i class="fas fa-bolt" style="font-size: 4rem; opacity: 0.25; color: var(--accent-gold);"></i>
          @endif
        </div>
      @endif
    </div>

    <!-- Details -->
    <div class="detail-info-col detail-info-panel animate-on-scroll from-right">
      <div class="detail-category-badge">Complimentary Service</div>
      @if(filled($service->icon))
        <div style="font-size: 2rem; margin-bottom: 10px;">{{ $service->icon }}</div>
      @endif
      <h1 class="detail-name">{{ $service->title }}</h1>

      <div class="detail-price" style="color: #4ade80;">Free</div>

      <p class="detail-description">{!! nl2br(e($service->description)) !!}</p>

      <div class="detail-highlights">
        <span><i class="fas fa-check-circle"></i> 100% Free</span>
        @if($service->hasDownload())
          <span><i class="fas fa-download"></i> Direct Download</span>
        @endif
        <span><i class="fas fa-bolt"></i> Quick Setup</span>
        <span><i class="fas fa-headset"></i> Puretec Support</span>
      </div>

      <div class="detail-actions">
        @if($service->hasDownload())
          <a
            href="{{ $service->downloadHref() }}"
            @if($service->isExternalDownload()) target="_blank" rel="noopener noreferrer" @endif
            class="btn btn-gold"
            style="flex: 1 1 100%; text-align: center;"
          >
            <i class="fas fa-download"></i>
            <span>Download Application</span>
          </a>
          <a href="{{ route('contact.index', ['subject' => 'Inquiry about Free Service: ' . $service->title]) }}" class="btn btn-outline" style="flex: 1 1 180px; text-align: center;">
            <span>Get Support</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        @else
          <a href="{{ route('contact.index', ['subject' => 'Inquiry about Free Service: ' . $service->title]) }}" class="btn btn-gold" style="flex: 1 1 200px; text-align: center;">
            <span>Get Started Now</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        @endif
        <a href="https://wa.me/{{ config('puretec.contact.whatsapp') }}?text={{ urlencode('Hello Puretec, I would like to get started with ' . $service->title) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="flex: {{ $service->hasDownload() ? '1 1 180px' : '0 1 auto' }}; text-align: center;">
          <i class="fab fa-whatsapp"></i>
          <span>WhatsApp</span>
        </a>
      </div>

      @if($service->hasDownload() && filled($service->downloadFileName))
        <div class="detail-file-meta">
          <i class="fas fa-file-code"></i>
          <span>{{ $service->downloadFileName }}</span>
        </div>
      @endif
    </div>
  </div>

  <!-- Reviews Section -->
  <div class="reviews-section animate-on-scroll scale-in stagger-2">
    <h2 class="reviews-title">Customer Reviews</h2>

    <div class="review-form-card">
      <h3>Write a Review</h3>
      <form id="service-review-form" class="review-form">
        <input type="hidden" name="freeServiceId" value="{{ $service->id }}">
        <div class="review-form-row">
          <input type="text" name="customerName" placeholder="Your Name" required class="review-input">
          <select name="rating" class="review-select">
            <option value="5">5 Stars - Excellent</option>
            <option value="4">4 Stars - Very Good</option>
            <option value="3">3 Stars - Good</option>
            <option value="2">2 Stars - Fair</option>
            <option value="1">1 Star - Poor</option>
          </select>
        </div>
        <textarea name="comment" placeholder="Share your experience..." rows="4" required class="review-textarea"></textarea>
        <button type="submit" class="review-submit">Submit Review</button>
      </form>
    </div>

    <div class="reviews-list" id="reviews-list">
      @if($reviews->isEmpty())
        <p class="review-empty">No reviews yet. Be the first to review this service!</p>
      @else
        @foreach($reviews as $review)
          <div class="review-item">
            <div class="review-item-header">
              <span class="review-item-name">{{ $review->customerName }}</span>
              <span class="review-item-stars">{!! star_rating_html($review->rating) !!}</span>
            </div>
            <p class="review-item-text">{!! nl2br(e($review->comment)) !!}</p>
            <small style="color: var(--text-tertiary);">{{ $review->createdAt->diffForHumans() }}</small>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</div>
</div>

<!-- Lightbox Overlay -->
<div class="lightbox-overlay">
  <button class="lightbox-close"><i class="fas fa-times"></i></button>
  <div class="lightbox-content">
    <div class="gallery-container fullscreen" data-gallery data-gallery-images='@json($galleryUrls)'>
      <img src="" alt="Fullscreen" class="gallery-image" style="object-fit: contain;">

      @if(count($galleryUrls) > 1)
        <button class="gallery-nav-btn prev"><i class="fas fa-chevron-left"></i></button>
        <button class="gallery-nav-btn next"><i class="fas fa-chevron-right"></i></button>

        <div class="gallery-controls">
          <span class="gallery-counter">1 / {{ count($galleryUrls) }}</span>
        </div>

        <div class="gallery-dots">
          @foreach($galleryUrls as $i => $img)
            <button class="gallery-dot {{ $i === 0 ? 'active' : '' }}"></button>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('service-review-form');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const submitBtn = form.querySelector('.review-submit');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Submitting...';
    submitBtn.disabled = true;

    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    try {
      const res = await fetch('{{ route("api.service-reviews") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(data)
      });

      const result = await res.json();

      if (res.ok) {
        showToast('Review submitted successfully!', 'success');
        form.reset();

        const list = document.getElementById('reviews-list');
        const emptyMsg = list.querySelector('.review-empty');
        if (emptyMsg) emptyMsg.remove();

        const stars = Array.from({length: 5}, (_, i) => i < parseInt(data.rating) ? '<i class="fas fa-star star-filled"></i>' : '<i class="fas fa-star star-empty"></i>').join('');

        const newItem = document.createElement('div');
        newItem.className = 'review-item animate-on-scroll scale-in animated';
        newItem.innerHTML = `
          <div class="review-item-header">
            <span class="review-item-name">${data.customerName.replace(/</g, "&lt;").replace(/>/g, "&gt;")}</span>
            <span class="review-item-stars">${stars}</span>
          </div>
          <p class="review-item-text">${data.comment.replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\n/g, "<br>")}</p>
          <small style="color: var(--text-tertiary);">just now</small>
        `;
        list.prepend(newItem);
      } else {
        showToast(result.message || result.error || 'Failed to submit review', 'error');
      }
    } catch (err) {
      showToast('An error occurred. Please try again.', 'error');
    } finally {
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
    }
  });
});
</script>
<script src="{{ asset('js/gallery.js') }}"></script>
@endpush
