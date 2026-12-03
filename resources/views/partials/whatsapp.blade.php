@php
  $whatsappNumber = config('puretec.contact.whatsapp');
  $whatsappMessage = urlencode('Hello Puretec, I would like to know more about your services.');
  $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$whatsappMessage}";
@endphp
<div class="whatsapp-wrapper animate-on-scroll">
  <div class="whatsapp-tooltip">
    <button class="whatsapp-tooltip-close" aria-label="Close tooltip"><i class="fas fa-times"></i></button>
    <div class="whatsapp-tooltip-badge">
      <span class="whatsapp-online-dot"></span> Online now
    </div>
    <p class="whatsapp-tooltip-text">
      <strong>Need help?</strong><br>
      Chat with us on WhatsApp! We usually reply in minutes.
    </p>
  </div>

  <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="whatsapp-button" aria-label="Chat with us on WhatsApp">
    <div class="whatsapp-pulse"></div>
    <div class="whatsapp-pulse2"></div>
    <i class="fab fa-whatsapp whatsapp-icon"></i>
  </a>
</div>
