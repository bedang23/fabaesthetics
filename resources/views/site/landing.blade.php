@extends('layouts.site')
@section('body_class', 'page-landing')
@php
  $c = $clinic;
  $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['whatsapp_text']);
  $featured = ['acne-scars-pigmentation', 'anti-ageing-injectables', 'medi-facials', 'hair-scalp', 'laser-treatments', 'thread-lift-skin-tightening'];
@endphp

@push('preload')
<link rel="preload" as="image" imagesrcset="{{ \App\Support\Img::srcset($c['doctor']['image'], 1200) }}" imagesizes="(min-width: 960px) 40vw, 92vw" fetchpriority="high">
@endpush

@section('minimal_header')
<header class="lp-header">
  <div class="wrap lp-header-in">
    <img src="{{ asset($c['logo']) }}" alt="Fab Aesthetics by Dr Samreen Khan" width="150" height="64">
    <a href="tel:{{ $c['phone'] }}" class="btn btn-primary btn-sm"><svg class="i"><use href="#i-phone"/></svg> {{ $c['phone_display'] }}</a>
  </div>
</header>
@endsection

@section('content')
<section class="lp-hero">
  <div class="wrap lp-hero-grid">
    <div class="lp-hero-copy">
      <p class="eyebrow">Fab Aesthetics · Andheri West, Mumbai</p>
      <h1 class="display">Achieve Healthy, Glowing Skin with <em>Expert Care!</em></h1>
      <p class="lead">Transform your skin today with advanced dermatology solutions by Dr. Samreen Khan — Gold Medalist (MUHS) and internationally trained aesthetic cosmetologist.</p>
      <ul class="check-list">
        <li><svg class="i"><use href="#i-check"/></svg>Personal consultation with Dr. Samreen Khan</li>
        <li><svg class="i"><use href="#i-check"/></svg>{{ \App\Support\Catalog::services()->count() }}+ advanced skin &amp; hair treatments</li>
        <li><svg class="i"><use href="#i-check"/></svg>{{ $c['rating']['value'] }}★ from {{ $c['rating']['count'] }}+ Google reviews</li>
      </ul>
      <div class="lp-doctor">
        {!! \App\Support\Img::tag($c['doctor']['image'], 'Dr. Samreen Khan, Fab Aesthetics', '(min-width: 960px) 40vw, 92vw', ['priority' => true, 'max' => 1200]) !!}
      </div>
    </div>
    <div class="book-card lp-form" id="book">
      <h2 class="h3">Book your consultation</h2>
      <p class="muted small">Share your details — our team will call you back to confirm a time.</p>
      @include('site.parts.booking-form', ['formId' => 'landing', 'action' => route('landingpageform.submit')])
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">What we treat</p>
      <h2 class="h2">Comprehensive skin care treatments for all your needs</h2>
    </div>
    <div class="lp-groups">
      @foreach($groups->whereIn('key', $featured) as $g)
        <div class="lp-group">
          <h3 class="h4">{{ $g['name'] }}</h3>
          <p>{{ $g['blurb'] }}</p>
          <p class="lp-group-list">{{ $g['services']->take(6)->pluck('title')->implode(' · ') }}</p>
        </div>
      @endforeach
    </div>
    <p class="center"><a href="#book" class="btn btn-primary" data-book>Get my treatment plan</a></p>
  </div>
</section>

@include('site.parts.results', ['items' => array_slice($c['before_after'], 0, 6)])
@include('site.parts.reviews')
@include('site.parts.faq', ['faqs' => array_slice($c['faqs'], 1, 5)])

<section class="section book" aria-labelledby="lp-final">
  <div class="wrap book-grid">
    <div class="book-copy">
      <p class="eyebrow eyebrow-light">Ready when you are</p>
      <h2 class="h2" id="lp-final">Speak to our team today</h2>
      <p>Call or WhatsApp <strong>{{ $c['phone_display'] }}</strong>, or leave your details and we'll call you back.</p>
      <div class="hero-actions">
        <a href="tel:{{ $c['phone'] }}" class="btn btn-light"><svg class="i"><use href="#i-phone"/></svg> Call now</a>
        <a href="{{ $wa }}" class="btn btn-ghost-light" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> WhatsApp</a>
      </div>
    </div>
    <div class="book-card">
      @include('site.parts.booking-form', ['formId' => 'landing2', 'action' => route('landingpageform.submit'), 'compact' => true])
    </div>
  </div>
</section>
@endsection

@section('minimal_footer')
<footer class="lp-footer">
  <div class="wrap">
    <p><strong>{{ $c['legal_name'] }}</strong> · {{ $c['address']['line1'] }}, {{ $c['address']['line2'] }}, {{ $c['address']['locality'] }}, {{ $c['address']['city'] }} {{ $c['address']['postcode'] }}</p>
    <p>© {{ date('Y') }} Fab Aesthetics · <a href="{{ url('/') }}">Visit our website</a></p>
  </div>
</footer>
@endsection
