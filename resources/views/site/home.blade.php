@extends('layouts.site')
@section('body_class', 'page-home')

@php
  $c = $clinic;
  $menu = config('menu');
  $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['whatsapp_text']);
  $heroSlides = [
    ['image' => 'assets/images/clinic/reception-lounge.jpg', 'alt' => 'Reception and lounge at Fab Aesthetics, Andheri West'],
    ['image' => 'assets/images/clinic/treatment-suite.jpg', 'alt' => 'Private treatment suite at Fab Aesthetics'],
    ['image' => 'assets/images/clinic/consultation-room.jpg', 'alt' => 'Consultation room at Fab Aesthetics, Oshiwara'],
  ];
  $gallery = [
    ['image' => 'assets/images/clinic/reception-lounge.jpg', 'alt' => 'Reception and waiting lounge at Fab Aesthetics', 'label' => 'Reception & lounge'],
    ['image' => 'assets/images/clinic/reception-signage.jpg', 'alt' => 'Fab Aesthetics by Dr. Samreen Khan sign at the clinic reception', 'label' => 'Welcome to Fab Aesthetics'],
    ['image' => 'assets/images/clinic/treatment-suite.jpg', 'alt' => 'Private treatment suite at Fab Aesthetics', 'label' => 'The treatment suite'],
    ['image' => 'assets/images/clinic/treatment-room.jpg', 'alt' => 'Treatment room with a pink treatment bed at Fab Aesthetics', 'label' => 'Private treatment rooms'],
    ['image' => 'assets/images/clinic/consultation-room.jpg', 'alt' => 'Consultation room at Fab Aesthetics', 'label' => 'Private consultations'],
  ];
@endphp

@if(config('menu.hero') === 'photo')
@push('preload')
<link rel="preload" as="image" imagesrcset="{{ \App\Support\Img::srcset($heroSlides[0]['image'], 1200) }}" imagesizes="(min-width: 960px) 56vw, 100vw" fetchpriority="high">
@endpush
@endif

@section('content')
{{-- 1. CLINIC LOGO + CLINIC PICTURE --}}
<section class="hero" aria-label="Fab Aesthetics clinic">
  <div class="hero-panel">
    <div class="hero-copy">
      <img class="hero-logo" src="{{ asset(config('menu.logos.' . config('menu.theme') . '.hero')) }}" alt="Fab Aesthetics by Dr. Samreen Khan" width="420" height="180">
      <span class="hero-rule" aria-hidden="true"><svg class="i"><use href="#i-sparkle"/></svg></span>
      <h1 class="hero-title">Precision. Radiance. <em>Confidence.</em></h1>
      <p class="hero-sub">Advanced skin, hair &amp; aesthetic treatments in Andheri West, Mumbai — led by Dr. Samreen Khan.</p>
      @if(config('menu.theme') === 'brand')
      <p class="hero-pill">Look better <i>•</i> Feel stronger</p>
      @else
      <p class="hero-pill">Science <i>•</i> Art <i>•</i> Care</p>
      @endif
      <div class="hero-actions">
        <a href="#book" class="btn btn-gold" data-book>Book a Consultation</a>
        <a href="{{ $wa }}" class="btn btn-line" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> WhatsApp</a>
      </div>
    </div>
  </div>
  @php $heroArt = ['reception' => ['hero-media--reception', 'site.parts.hero-reception'], 'arch' => ['hero-media--arch', 'site.parts.hero-arch'], 'illustration' => ['hero-media--art', 'site.parts.hero-illustration']][config('menu.hero')] ?? null; @endphp
  @if($heroArt)
  <div class="hero-media {{ $heroArt[0] }}">
    @include($heroArt[1])
    <a class="hero-caption" href="{{ $c['map_link'] }}" target="_blank" rel="noopener">
      <svg class="i"><use href="#i-pin"/></svg>
      <span><small>Visit the clinic</small>Vicino Mega Mall, Oshiwara, Andheri West</span>
    </a>
  </div>
  @else
  <div class="hero-media" data-slides>
    @foreach($heroSlides as $i => $s)
      <figure class="hero-slide {{ $i === 0 ? 'is-active' : '' }}">
        {{-- later slides load eagerly so the crossfade never shows an empty frame --}}
        {!! $i === 0 ? \App\Support\Img::tag($s['image'], $s['alt'], '(min-width: 960px) 56vw, 100vw', ['priority' => true]) : str_replace('loading="lazy"', 'loading="eager"', \App\Support\Img::tag($s['image'], $s['alt'], '(min-width: 960px) 56vw, 100vw')) !!}
      </figure>
    @endforeach
    <div class="hero-dots" aria-hidden="true">
      @foreach($heroSlides as $i => $s)<span class="{{ $i === 0 ? 'is-active' : '' }}"></span>@endforeach
    </div>
  </div>
  @endif
</section>

{{-- Concern strip (Queens-style icon bar) --}}
<section class="concerns" aria-label="Browse treatments">
  <div class="wrap">
    <ul class="concern-bar">
      @foreach(['lift', 'boost', 'glow', 'peel', 'hair', 'laser'] as $key)
        @php $cat = $menu['categories'][$key]; @endphp
        <li><a href="{{ url('services') }}#{{ $key }}" data-filter-link="{{ $key }}"><span class="concern-ico"><svg class="i"><use href="#i-{{ $cat['icon'] }}"/></svg></span>{{ $cat['label'] }}</a></li>
      @endforeach
    </ul>
  </div>
</section>

{{-- 2. MEET THE FOUNDER --}}
<section class="section founder" aria-labelledby="founder-title">
  <div class="wrap founder-grid">
    <div class="founder-media">
      <div class="founder-frame">
        {!! \App\Support\Img::tag($c['doctor']['image'], 'Dr. Samreen Khan, founder of Fab Aesthetics', '(min-width: 960px) 46vw, 92vw', ['max' => 1200]) !!}
      </div>
      <p class="founder-badge"><strong>10+</strong><span>years of<br>clinical practice</span></p>
    </div>
    <div class="founder-copy">
      <p class="eyebrow">Meet the founder</p>
      <h2 class="h2" id="founder-title">Dr. Samreen Khan</h2>
      <p class="founder-role">{{ $c['doctor']['role'] }}</p>
      <p class="founder-lead">Dr. Samreen built Fab Aesthetics for people who want real, natural-looking results — delivered with medical precision and genuine care.</p>
      <p>{{ $c['doctor']['short'] }}</p>
      <p class="muted">{{ \Illuminate\Support\Str::limit($c['doctor']['long'], 280) }}</p>
      <ul class="founder-creds">
        @foreach($c['doctor']['credentials'] as $cr)
          <li><svg class="i"><use href="#i-award"/></svg>{{ $cr }}</li>
        @endforeach
      </ul>
      <div class="founder-actions">
        <a href="{{ url('about') }}" class="btn btn-dark">Know more</a>
        <a href="#book" class="btn btn-line-dark" data-book>Book with Dr. Samreen</a>
      </div>
    </div>
  </div>
</section>

{{-- 3. INSIDE THE CLINIC --}}
<section class="section clinic" aria-labelledby="clinic-title">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Inside the clinic</p>
      <h2 class="h2" id="clinic-title">One clinic. Every treatment, under one roof.</h2>
      <p class="muted">A calm, private space in Vicino Mega Mall, Oshiwara — with dedicated treatment suites and advanced, medical-grade devices.</p>
    </div>
    <div class="clinic-mosaic">
      @foreach($gallery as $i => $g)
        <figure class="mosaic-{{ $i + 1 }}">
          {!! \App\Support\Img::tag($g['image'], $g['alt'], $i === 0 ? '(min-width: 960px) 50vw, 92vw' : '(min-width: 960px) 25vw, 46vw', ['max' => 1200]) !!}
          <figcaption>{{ $g['label'] }}</figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>

{{-- 4. SIGNATURE TREATMENTS: Skin Booster, Anti-Wrinkle, Dermal Filler, Thread Lift --}}
<section class="section signature" aria-labelledby="signature-title">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow eyebrow-light">Signature treatments</p>
      <h2 class="h2" id="signature-title">The treatments our clients love most</h2>
    </div>
    <div class="sig-grid">
      @foreach($menu['signature'] as $i => $t)
        @php $svc = \App\Support\Catalog::findBySlug($t['slug']); @endphp
        <article class="sig-card">
          <div class="sig-media">
            @if($svc && $svc->image_path)
              {!! \App\Support\Img::tag($svc->image_path, $t['name'] . ' at Fab Aesthetics', '(min-width: 1100px) 25vw, (min-width: 640px) 46vw, 92vw', ['max' => 800]) !!}
            @endif
            <span class="sig-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          </div>
          <div class="sig-body">
            <p class="sig-tag">{{ $t['tag'] }}</p>
            <h3 class="sig-title">{{ $t['name'] }}</h3>
            <p>{{ $t['text'] }}</p>
            <div class="sig-actions">
              @if($svc)<a href="{{ $svc->url }}" class="m-link">Know more <svg class="i"><use href="#i-arrow"/></svg></a>@endif
              <a href="#book" class="m-link m-link--book" data-book data-treatment="{{ $t['name'] }}">Book <svg class="i"><use href="#i-calendar"/></svg></a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- Mission + numbers --}}
<section class="mission" aria-label="Our mission">
  <div class="wrap">
    @if(config('menu.theme') === 'brand')
    <p class="mission-quote">We believe aesthetic care should enhance who you are, <em>not change who you are.</em></p>
    @else
    <p class="mission-quote">Dr. Samreen’s objective is to offer advanced, internationally benchmarked aesthetic care under one roof — personal, honest and medically safe.</p>
    @endif
    <dl class="mission-stats">
      <div><dd data-count="10">10+</dd><dt>Years of experience</dt></div>
      <div><dd>{{ count($menu['services']) + count($menu['signature']) }}+</dd><dt>Advanced treatments</dt></div>
      <div><dd>{{ $c['rating']['value'] }}★</dd><dt>Google rating</dt></div>
      <div><dd>{{ $c['rating']['count'] }}+</dd><dt>Happy reviews</dt></div>
    </dl>
  </div>
</section>

{{-- 5. OUR SERVICES --}}
<section class="section services" id="services" aria-labelledby="services-title">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Our services</p>
      <h2 class="h2" id="services-title">Skin tightening, face lift <em>&amp; beyond.</em></h2>
      <p class="muted">A curated menu of medical-grade aesthetic treatments — personally selected, combined and prescribed by Dr. Samreen Khan.</p>
    </div>
    @include('site.parts.menu-grid')
  </div>
</section>

{{-- Celebrities --}}
<section class="section celebs" aria-labelledby="celebs-title">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Trusted by celebrities</p>
      <h2 class="h2" id="celebs-title">Familiar faces, the same personal care</h2>
    </div>
    {{-- Managed in Admin → Celebrities. Each photo keeps its own shape (no cropping); click to enlarge. --}}
    <div class="celeb-row">
      @foreach(\App\Models\Celebrity::forHomePage() as $cel)
        @php [$cw, $ch] = \App\Support\Img::dimensions($cel->image); $alt = $cel->name . ' with Dr. Samreen Khan at Fab Aesthetics'; @endphp
        <figure class="celeb" style="--ar: {{ $cw && $ch ? round($cw / $ch, 4) : '0.8' }}">
          <button type="button" class="celeb-open" data-lightbox="{{ \App\Support\Img::url($cel->image, 1600) }}" data-caption="{{ $alt }}" aria-label="Enlarge photo: {{ $alt }}">
            {!! \App\Support\Img::tag($cel->image, $alt, '(min-width: 900px) 34vw, 92vw', ['max' => 1200]) !!}
            <span class="celeb-zoom" aria-hidden="true"><svg class="i"><use href="#i-search"/></svg></span>
          </button>
          <figcaption>{{ $cel->name }}</figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>

@include('site.parts.reviews')

@include('site.parts.book-section', ['title' => 'Book your consultation'])
@endsection
