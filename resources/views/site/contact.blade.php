@extends('layouts.site')
@section('body_class', 'page-contact')
@php $c = $clinic; $a = $c['address']; $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['whatsapp_text']); @endphp

@section('content')
@include('site.parts.page-header', [
  'eyebrow' => 'Contact us',
  'title' => 'Contact Fab Aesthetics',
  'lead' => 'Book a consultation with Dr. Samreen Khan — call, WhatsApp, email or visit us at Vicino Mega Mall, Oshiwara, Andheri West, Mumbai.',
])

<section class="section">
  <div class="wrap contact-cards">
    <a class="contact-card" href="tel:{{ $c['phone'] }}"><svg class="i"><use href="#i-phone"/></svg><h2 class="h4">Call us</h2><p>{{ $c['phone_display'] }}</p></a>
    <a class="contact-card" href="{{ $wa }}" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg><h2 class="h4">WhatsApp</h2><p>Chat with our team</p></a>
    <a class="contact-card" href="mailto:{{ $c['email'] }}"><svg class="i"><use href="#i-mail"/></svg><h2 class="h4">Email</h2><p>{{ $c['email'] }}</p></a>
    <a class="contact-card" href="{{ $c['map_link'] }}" target="_blank" rel="noopener"><svg class="i"><use href="#i-pin"/></svg><h2 class="h4">Visit</h2><p>Oshiwara, Andheri West</p></a>
  </div>
</section>

<section class="section section--tint" id="book" aria-labelledby="form-title">
  <div class="wrap contact-grid">
    <div class="book-card">
      <h2 class="h3" id="form-title">Request a consultation</h2>
      <p class="muted">Share your details and we'll call you to confirm a convenient slot.</p>
      @include('site.parts.booking-form', ['formId' => 'contact'])
    </div>
    <div class="map-card">
      <div class="map-facade" data-map="{{ $c['map_embed'] }}">
        <button type="button" class="btn btn-primary" data-map-load><svg class="i"><use href="#i-pin"/></svg> Show map</button>
        <p>Map loads from Google when you click.</p>
      </div>
      <address class="map-address">
        <strong>{{ $c['legal_name'] }}</strong><br>
        {{ $a['line1'] }}, {{ $a['line2'] }},<br>{{ $a['locality'] }}, {{ $a['city'] }} {{ $a['postcode'] }}, {{ $a['region'] }}
      </address>
      <a href="{{ $c['map_link'] }}" class="link-more" target="_blank" rel="noopener">Open in Google Maps <svg class="i"><use href="#i-arrow"/></svg></a>
      <p class="muted small">Easily reachable from {{ implode(', ', array_slice($c['area_served'], 1, 6)) }}.</p>
    </div>
  </div>
</section>

@include('site.parts.reviews')
@include('site.parts.faq', ['faqs' => array_slice($c['faqs'], 0, 4)])
@endsection
