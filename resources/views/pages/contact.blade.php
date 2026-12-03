@extends('layouts.app')

@section('title', 'Contact Us')
@section('description', 'Get in touch with Puretec for premium software development and IT solutions in Sri Lanka.')

@section('content')
<div class="contact-page">
  <section class="contact-hero">
    <div class="container">
      <div class="section-header centered animate-on-scroll">
        <div class="section-eyebrow-tag">Start a Conversation</div>
        <div class="section-header-line"></div>
        <h1 class="section-header-title">Get in Touch</h1>
        <p class="section-header-subtitle">
          Have a project in mind? We'd love to hear about it. Reach out to discuss how we can help elevate your business.
        </p>
      </div>
    </div>
  </section>

  <section class="listing-body surface-light">
    <div class="container">
    <div class="contact-grid">
      <!-- Contact Form -->
      <div class="contact-form-section contact-form-card animate-on-scroll from-left">
        <h2 class="contact-form-title">Send us a message</h2>
        <p class="contact-form-subtitle">Fill out the form below and our team will get back to you within 24 hours.</p>

        <form id="contact-form" class="contact-form">
          <div class="contact-form-row">
            <div class="contact-form-field">
              <label class="input-label">Your Name <span style="color:var(--accent-gold)">*</span></label>
              <input type="text" name="name" class="input-field" placeholder="John Doe" required>
            </div>
            <div class="contact-form-field">
              <label class="input-label">Email Address <span style="color:var(--accent-gold)">*</span></label>
              <input type="email" name="email" class="input-field" placeholder="john@example.com" required>
            </div>
          </div>

          <div class="contact-form-field">
            <label class="input-label">Subject <span style="color:var(--accent-gold)">*</span></label>
            <input type="text" name="subject" class="input-field" placeholder="How can we help?" value="{{ $subject }}" required>
          </div>

          <div class="contact-form-field">
            <label class="input-label">Message <span style="color:var(--accent-gold)">*</span></label>
            <textarea name="message" class="input-field" rows="6" placeholder="Tell us about your project..." required></textarea>
          </div>

          <button type="submit" class="btn btn-gold contact-form-submit">
            <span>Send Message</span>
            <i class="fas fa-paper-plane"></i>
          </button>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="contact-info-section animate-on-scroll from-right">
        <div class="contact-info-card surface-dark-panel">
          <h3 class="contact-info-title">Contact Information</h3>

          <div class="contact-info-list">
            <div class="contact-info-item">
              <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
              <div>
                <span class="contact-info-label">Email Us</span>
                <a href="mailto:{{ config('puretec.contact.email') }}" class="contact-info-value">{{ config('puretec.contact.email') }}</a>
              </div>
            </div>

            <div class="contact-info-item">
              <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
              <div>
                <span class="contact-info-label">Call Us</span>
                <a href="tel:{{ config('puretec.contact.phone') }}" class="contact-info-value">{{ config('puretec.contact.phone') }}</a>
              </div>
            </div>

            <div class="contact-info-item">
              <div class="contact-info-icon"><i class="fab fa-whatsapp"></i></div>
              <div>
                <span class="contact-info-label">WhatsApp</span>
                <a href="https://wa.me/{{ config('puretec.contact.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="contact-info-value">+{{ config('puretec.contact.whatsapp') }}</a>
              </div>
            </div>

            <div class="contact-info-item">
              <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
              <div>
                <span class="contact-info-label">Location</span>
                <span class="contact-info-value" style="color: var(--text-secondary)">Sri Lanka</span>
              </div>
            </div>
          </div>

          <div class="contact-social-section">
            <h4 class="contact-social-title">Follow Us</h4>
            <div class="contact-social-links">
              <a href="https://facebook.com/pureteclk" target="_blank" rel="noopener noreferrer" class="contact-social-link"><i class="fab fa-facebook-f"></i></a>
              <a href="https://linkedin.com/company/pureteclk" target="_blank" rel="noopener noreferrer" class="contact-social-link"><i class="fab fa-linkedin-in"></i></a>
              <a href="https://instagram.com/pureteclk" target="_blank" rel="noopener noreferrer" class="contact-social-link"><i class="fab fa-instagram"></i></a>
              <a href="https://twitter.com/pureteclk" target="_blank" rel="noopener noreferrer" class="contact-social-link"><i class="fab fa-twitter"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/contact.js') }}"></script>
@endpush
