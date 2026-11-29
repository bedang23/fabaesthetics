@php $wa = 'https://wa.me/' . $clinic['whatsapp'] . '?text=' . rawurlencode($clinic['whatsapp_text']); @endphp
{{-- Floating WhatsApp (desktop) + sticky action bar (mobile) --}}
<a href="{{ $wa }}" class="wa-float" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><svg class="i"><use href="#i-whatsapp"/></svg></a>
<nav class="action-bar" aria-label="Quick contact">
  <a href="tel:{{ $clinic['phone'] }}"><svg class="i"><use href="#i-phone"/></svg><span>Call</span></a>
  <a href="{{ $wa }}" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg><span>WhatsApp</span></a>
  <a href="#book" class="action-book" data-book><svg class="i"><use href="#i-calendar"/></svg><span>Book Now</span></a>
</nav>
