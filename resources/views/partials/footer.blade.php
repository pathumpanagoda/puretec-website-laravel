<!-- Footer -->
<footer class="footer">
  <div class="footer-top-border"></div>
  <div class="footer-ambient-glow" aria-hidden="true"></div>
  <div class="footer-container">

    <!-- Brand Column -->
    <div class="footer-column">
      <div class="footer-brand animate-on-scroll scale-in">
        <img src="{{ asset('assets/primary-logo.png') }}" alt="Puretec — The Art of Refined Technology" class="footer-cover-logo">
      </div>
      <p class="footer-description animate-on-scroll">
        We specialize in crafting exceptional digital experiences. From custom software and POS systems to modern web
        applications and digital growth, our solutions elevate your business in the modern digital landscape.
      </p>
      <div class="footer-social-links animate-on-scroll stagger-2">
        <a href="https://facebook.com/pureteclk" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook">
          <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://linkedin.com/company/pureteclk" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="LinkedIn">
          <i class="fab fa-linkedin-in"></i>
        </a>
        <a href="https://instagram.com/pureteclk" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="https://twitter.com/pureteclk" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Twitter">
          <i class="fab fa-twitter"></i>
        </a>
      </div>
    </div>

    <!-- Quick Links Column -->
    <div class="footer-column animate-on-scroll stagger-1">
      <h3 class="footer-column-title">Navigation</h3>
      <div class="footer-divider"></div>
      <ul class="footer-link-list">
        <li>
          <a href="{{ route('home') }}" class="footer-link">
            <i class="fas fa-chevron-right footer-link-arrow"></i> Home
          </a>
        </li>
        <li>
          <a href="{{ route('products.index') }}" class="footer-link">
            <i class="fas fa-chevron-right footer-link-arrow"></i> Products
          </a>
        </li>
        <li>
          <a href="{{ route('free-services.index') }}" class="footer-link">
            <i class="fas fa-chevron-right footer-link-arrow"></i> Free Services
          </a>
        </li>
        <li>
          <a href="{{ route('feedbacks.index') }}" class="footer-link">
            <i class="fas fa-chevron-right footer-link-arrow"></i> Feedbacks
          </a>
        </li>
        <li>
          <a href="{{ route('contact.index') }}" class="footer-link">
            <i class="fas fa-chevron-right footer-link-arrow"></i> Contact Us
          </a>
        </li>
      </ul>
    </div>

    <!-- Contact Column -->
    <div class="footer-column animate-on-scroll stagger-2">
      <h3 class="footer-column-title">Contact Us</h3>
      <div class="footer-divider"></div>
      <div class="footer-contact-list">
        <a href="mailto:{{ config('puretec.contact.email') }}" class="footer-contact-item">
          <span class="footer-contact-icon-wrap"><i class="fas fa-envelope footer-contact-icon"></i></span>
          <span>{{ config('puretec.contact.email') }}</span>
        </a>
        <a href="tel:{{ config('puretec.contact.phone') }}" class="footer-contact-item">
          <span class="footer-contact-icon-wrap"><i class="fas fa-phone-alt footer-contact-icon"></i></span>
          <span>{{ config('puretec.contact.phone') }}</span>
        </a>
        <div class="footer-contact-item">
          <span class="footer-contact-icon-wrap"><i class="fas fa-map-marker-alt footer-contact-icon"></i></span>
          <span>Sri Lanka · Serving Worldwide</span>
        </div>
      </div>
      <div class="footer-status-pill">
        <span class="footer-status-dot"></span>
        <span>Accepting new projects</span>
      </div>
    </div>

  </div>

  <div class="footer-bottom-bar">
    <div class="footer-container footer-bottom-inner">
      <p class="footer-copyright">
        &copy; {{ date('Y') }} Puretec. All rights reserved. Crafted by Puretec Team.
      </p>
      <p class="footer-tagline-mini">The Art of Refined Technology</p>
    </div>
  </div>
</footer>
