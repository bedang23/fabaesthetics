@extends('layouts.site')
{{-- Pillar landing page (Google Ads + SEO). Content: config/landing.php — the SEO team's text, verbatim; **…** = bold keyword.
     Expects $page, $preview (true = page is OFF and an admin is previewing it). --}}
@section('body_class', 'page-landing page-pillar')
@php
  use App\Support\LandingPages as LP;
  $c = $clinic;
  $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode('Hi, I would like to know more about ' . LP::plain($page['name']) . '.');
  $treatment = LP::plain($page['name']);
  $lists = 0;
  $isAddress = fn ($t) => (bool) preg_match('/^(Clinic Location|Visit Us|Clinic Address):/i', $t);
@endphp

@push('styles')
<link rel="stylesheet" href="{{ asset('d5/css/pillar.css') }}?v={{ @filemtime(public_path('d5/css/pillar.css')) }}">
@endpush

@section('minimal_header')
<header class="lp-header">
  <div class="wrap lp-header-in">
    <a href="{{ url('/') }}"><img src="{{ asset($c['logo']) }}" alt="Fab Aesthetics by Dr Samreen Khan" width="150" height="64"></a>
    <div class="pl-header-actions">
      <a href="{{ $wa }}" class="btn btn-outline btn-sm pl-hide-sm" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> WhatsApp</a>
      <a href="tel:{{ $c['phone'] }}" class="btn btn-primary btn-sm"><svg class="i"><use href="#i-phone"/></svg> {{ $c['phone_display'] }}</a>
    </div>
  </div>
</header>
@endsection

@section('content')
@if($preview)
  <div class="pl-preview" role="status">
    <strong>Preview — this page is OFF.</strong> Visitors and Google get “page not found”. Only you can see it because you are logged in to the admin panel.
    <a href="{{ url('admin/landing-pages') }}">Switch it on in Admin → Landing pages</a>
  </div>
@endif

<section class="lp-hero pl-hero">
  <div class="wrap lp-hero-grid">
    <div class="lp-hero-copy">
      <p class="eyebrow">Fab Aesthetics · Oshiwara, Andheri West</p>
      <h1 class="pl-h1">{{ $page['h1'] }}</h1>
      @foreach($page['intro'] as $para)
        <p class="lead">{{ LP::md($para) }}</p>
      @endforeach
      <div class="hero-actions">
        <a href="#book" class="btn btn-primary">{{ $page['cta'] }}</a>
        <a href="{{ $wa }}" class="btn btn-outline" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> {{ $page['cta_secondary'] }}</a>
      </div>
      <div class="pl-trust">
        {!! \App\Support\Img::tag($c['doctor']['headshot'], $c['doctor']['name'], '64px', ['max' => 160, 'class' => 'pl-trust-img']) !!}
        <div>
          <strong>{{ $c['doctor']['name'] }}</strong>
          <span>Gold Medalist (MUHS) · Internationally trained aesthetic cosmetologist</span>
          <span class="pl-stars" aria-label="{{ $c['rating']['value'] }} out of 5 on Google">★★★★★ <b>{{ $c['rating']['value'] }}</b> from {{ $c['rating']['count'] }}+ Google reviews</span>
        </div>
      </div>
    </div>
    <div class="book-card lp-form" id="book">
      <h2 class="h3">{{ $page['cta'] }}</h2>
      <p class="muted small">Share your details — our team will call you back to confirm a time.</p>
      @include('site.parts.booking-form', ['formId' => 'pillar', 'action' => route('landingpageform.submit'), 'selected' => $treatment])
    </div>
  </div>
</section>

@foreach($page['sections'] as $si => $s)
  @php $sid = 'pl-s' . $si; @endphp

  @if($s['type'] === 'list')
    @php $lists++; @endphp
    @if($lists === 1)
      {{-- concerns --}}
      <section class="section pl-concerns" aria-labelledby="{{ $sid }}">
        <div class="wrap">
          <div class="section-head center">
            <p class="eyebrow">Concerns we treat</p>
            <h2 class="h2" id="{{ $sid }}">{{ $s['heading'] }}</h2>
          </div>
          <ul class="pl-concern-grid">
            @foreach($s['items'] as $it)
              <li class="pl-concern">
                <span class="pl-concern-ico" aria-hidden="true"><svg class="i"><use href="#i-check"/></svg></span>
                <div>
                  @if($it['label'])<h3 class="pl-concern-title">{{ LP::md($it['label']) }}</h3>@endif
                  <p>{{ LP::md($it['text']) }}</p>
                </div>
              </li>
            @endforeach
          </ul>
        </div>
      </section>
    @else
      {{-- treatments --}}
      <section class="section pl-treatments" aria-labelledby="{{ $sid }}">
        <div class="wrap">
          <div class="section-head center">
            <p class="eyebrow">Treatments</p>
            <h2 class="h2" id="{{ $sid }}">{{ $s['heading'] }}</h2>
          </div>
          <ol class="pl-treat-list">
            @foreach($s['items'] as $it)
              <li class="pl-treat">
                <span class="pl-treat-no" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="pl-treat-body">
                  @if($it['label'])<h3 class="pl-treat-title">{{ LP::md($it['label']) }}</h3>@endif
                  <p>{{ LP::md($it['text']) }}</p>
                  @if(!empty($it['sub']))
                    <ul class="pl-sub">
                      @foreach($it['sub'] as $sub)
                        <li>@if($sub['label'])<strong class="pl-sub-title">{{ LP::md($sub['label']) }}:</strong> @endif{{ LP::md($sub['text']) }}</li>
                      @endforeach
                    </ul>
                  @endif
                </div>
              </li>
            @endforeach
          </ol>
          <p class="center"><a href="#book" class="btn btn-primary">{{ $page['cta'] }}</a></p>
        </div>
      </section>
    @endif

  @elseif($s['type'] === 'table')
    <section class="section pl-guide" aria-labelledby="{{ $sid }}">
      <div class="wrap">
        <div class="section-head center">
          <p class="eyebrow">At a glance</p>
          <h2 class="h2" id="{{ $sid }}">{{ $s['heading'] }}</h2>
        </div>
        <div class="pl-table-wrap">
          <table class="pl-table">
            <thead><tr>@foreach($s['headers'] as $h)<th scope="col">{{ $h }}</th>@endforeach</tr></thead>
            <tbody>
              @foreach($s['rows'] as $row)
                <tr>
                  @foreach($row as $ci => $cell)
                    @if($ci === 0)<th scope="row">{{ LP::md($cell) }}</th>
                    @else<td data-label="{{ $s['headers'][$ci] ?? '' }}">{{ LP::md($cell) }}</td>@endif
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </section>

  @elseif($s['type'] === 'text')
    <section class="section pl-why" aria-labelledby="{{ $sid }}">
      <div class="wrap pl-why-grid">
        <div class="pl-why-copy">
          <p class="eyebrow">Why Fab Aesthetics</p>
          <h2 class="h2" id="{{ $sid }}">{{ $s['heading'] }}</h2>
          @foreach($s['paragraphs'] as $para)
            @if($isAddress($para))
              <div class="pl-address">
                <svg class="i"><use href="#i-pin"/></svg>
                <div>
                  <p>{{ LP::md($para) }}</p>
                  <p class="pl-address-links">
                    <a href="{{ $c['map_link'] }}" target="_blank" rel="noopener">Get directions</a> ·
                    <a href="tel:{{ $c['phone'] }}">{{ $c['phone_display'] }}</a>
                  </p>
                </div>
              </div>
            @else
              <p>{{ LP::md($para) }}</p>
            @endif
          @endforeach
        </div>
        <figure class="pl-why-photo">
          {!! \App\Support\Img::tag($c['doctor']['image'], $c['doctor']['name'] . ' at Fab Aesthetics, Oshiwara, Andheri West', '(min-width: 960px) 40vw, 92vw', ['max' => 1200]) !!}
          <figcaption><strong>{{ $c['doctor']['name'] }}</strong> · Gold Medalist (MUHS)</figcaption>
        </figure>
      </div>
    </section>

  @elseif($s['type'] === 'faq')
    <section class="section faq-section" id="faq" aria-labelledby="{{ $sid }}">
      <div class="wrap faq-grid">
        <div class="faq-intro">
          <p class="eyebrow">Good to know</p>
          <h2 class="h2" id="{{ $sid }}">{{ $s['heading'] }}</h2>
          <p class="muted">Still have a question? Our team is happy to help.</p>
          <a href="tel:{{ $c['phone'] }}" class="btn btn-outline"><svg class="i"><use href="#i-phone"/></svg> {{ $c['phone_display'] }}</a>
        </div>
        <div class="accordion">
          @foreach($s['items'] as $i => $f)
            <details @if($i === 0) open @endif>
              <summary>{{ LP::plain($f['q']) }}<span class="acc-icon" aria-hidden="true"></span></summary>
              <div class="acc-body"><p>{{ LP::md($f['a']) }}</p></div>
            </details>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endforeach

<section class="section book" aria-labelledby="pl-final">
  <div class="wrap book-grid">
    <div class="book-copy">
      <p class="eyebrow eyebrow-light">Ready when you are</p>
      <h2 class="h2" id="pl-final">{{ $page['cta'] }}</h2>
      <p>Call or WhatsApp <strong>{{ $c['phone_display'] }}</strong>, or leave your details and we'll call you back.</p>
      <div class="hero-actions">
        <a href="tel:{{ $c['phone'] }}" class="btn btn-light"><svg class="i"><use href="#i-phone"/></svg> Call now</a>
        <a href="{{ $wa }}" class="btn btn-ghost-light" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> WhatsApp</a>
      </div>
    </div>
    <div class="book-card">
      @include('site.parts.booking-form', ['formId' => 'pillar2', 'action' => route('landingpageform.submit'), 'compact' => true, 'selected' => $treatment])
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
