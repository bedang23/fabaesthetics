{{-- Appointment band with the main lead form (anchor #book). Params: $selected, $title --}}
@php $c = $clinic; $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['whatsapp_text']); @endphp
<section class="section book" id="book" aria-labelledby="book-title">
  <div class="wrap book-grid">
    <div class="book-copy">
      <p class="eyebrow eyebrow-light">Book an appointment</p>
      <h2 class="h2" id="book-title">{{ $title ?? 'Begin your journey to great skin' }}</h2>
      <p>Ask for a consultation to assess and identify your skin concern and get the best results. Share your details and our team will call you to fix a convenient time with Dr. Samreen Khan.</p>
      <ul class="book-contact">
        <li><a href="tel:{{ $c['phone'] }}"><svg class="i"><use href="#i-phone"/></svg><span><small>Call to know more</small>{{ $c['phone_display'] }}</span></a></li>
        <li><a href="{{ $wa }}" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg><span><small>Chat on WhatsApp</small>Quick replies</span></a></li>
        <li><a href="mailto:{{ $c['email'] }}"><svg class="i"><use href="#i-mail"/></svg><span><small>Email</small>{{ $c['email'] }}</span></a></li>
        <li><a href="{{ $c['map_link'] }}" target="_blank" rel="noopener"><svg class="i"><use href="#i-pin"/></svg><span><small>Visit us</small>Vicino Mega Mall, Oshiwara, Andheri West</span></a></li>
      </ul>
    </div>
    <div class="book-card">
      <h3 class="book-card-title">Request a consultation</h3>
      @include('site.parts.booking-form', ['formId' => 'book', 'selected' => $selected ?? ''])
    </div>
  </div>
</section>
