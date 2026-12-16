@extends('layouts.site')
@section('body_class', 'page-service')
@php $c = $clinic; $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode('Hi Fab Aesthetics, I would like to know more about ' . $service->title . '.'); @endphp

@push('preload')
@if($service->image_path)
<link rel="preload" as="image" imagesrcset="{{ \App\Support\Img::srcset($service->image_path, 1200) }}" imagesizes="(min-width: 960px) 42vw, 92vw" fetchpriority="high">
@endif
@endpush

@section('content')
<section class="svc-hero">
  <div class="wrap svc-hero-grid">
    <div class="svc-hero-copy">
      @include('site.parts.breadcrumbs')
      <p class="eyebrow"><a href="{{ $group['url'] }}">{{ $group['name'] }}</a></p>
      <h1 class="h1">{{ $h1 }}</h1>
      <p class="lead">{{ $service->summary }}</p>
      <div class="hero-actions">
        <a href="#book" class="btn btn-primary" data-book>Book {{ $service->title }} consultation</a>
        <a href="{{ $wa }}" class="btn btn-ghost" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> Ask on WhatsApp</a>
      </div>
      <p class="byline"><svg class="i"><use href="#i-award"/></svg> Treatment by <a href="{{ url('about') }}">{{ $c['doctor']['name'] }}</a> · Gold Medalist, MUHS</p>
    </div>
    <div class="svc-hero-media">
      <div class="frame">
        {!! \App\Support\Img::tag($service->image_path, $service->image_alt_text, '(min-width: 960px) 42vw, 92vw', ['priority' => true, 'max' => 1200]) !!}
      </div>
    </div>
  </div>
  @if($service->glance)
  <div class="wrap">
    <dl class="glance">
      @foreach($service->glance as $label => $value)
        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
      @endforeach
    </dl>
  </div>
  @endif
</section>

<div class="wrap article-layout">
  <article class="article-main">
    @if(count($content['toc']) > 2)
      <details class="toc" open>
        <summary>On this page</summary>
        <ol>
          @foreach($content['toc'] as $t)<li><a href="#{{ $t['id'] }}">{{ $t['text'] }}</a></li>@endforeach
        </ol>
      </details>
    @endif
    <div class="prose">
      {!! $content['html'] !!}
    </div>

    @if($video)
      <section class="inline-block" aria-labelledby="video-title">
        <h2 id="video-title">{{ $service->title }} with Dr. Samreen Khan</h2>
        @include('site.parts.video', ['v' => $video, 'caption' => true, 'sizes' => '(min-width: 960px) 60vw, 92vw'])
      </section>
    @endif

    @if($result)
      <section class="inline-block" aria-labelledby="result-title">
        <h2 id="result-title">{{ $service->title }} before &amp; after</h2>
        <figure class="result result--inline">
          <button type="button" class="result-zoom" data-lightbox="{{ \App\Support\Img::url($result['image'], 1600) }}" data-caption="{{ $result['title'] }} — before & after at Fab Aesthetics">
            {!! \App\Support\Img::tag($result['image'], $service->title . ' before and after at Fab Aesthetics, Mumbai', '(min-width: 960px) 50vw, 92vw', ['max' => 1200]) !!}
          </button>
          <figcaption>Real result at Fab Aesthetics. Individual results vary.</figcaption>
        </figure>
      </section>
    @endif

    <aside class="author-box" aria-label="About the doctor">
      {!! \App\Support\Img::tag($c['doctor']['headshot'], $c['doctor']['name'], '96px', ['max' => 480, 'class' => 'author-img']) !!}
      <div>
        <p class="author-label">Treatment led by</p>
        <p class="author-name"><a href="{{ url('about') }}">{{ $c['doctor']['name'] }}</a></p>
        <p class="muted">{{ $c['doctor']['role'] }} · Gold Medalist, MUHS. @if($service->updated_at) Page updated {{ $service->updated_at->format('F Y') }}. @endif</p>
      </div>
    </aside>
  </article>

  <aside class="article-side">
    <div class="side-card side-sticky">
      <p class="side-title">Book a consultation</p>
      <p class="muted small">Get a personalised {{ strtolower($service->title) }} plan from Dr. Samreen Khan.</p>
      @include('site.parts.booking-form', ['formId' => 'side', 'selected' => $service->title, 'compact' => true])
    </div>
    @if($related->count())
    <nav class="side-card" aria-label="{{ $group['name'] }}">
      <p class="side-title">{{ $group['short'] }} treatments</p>
      <ul class="side-links">
        @foreach($related as $r)<li><a href="{{ $r->url }}">{{ $r->title }} <svg class="i"><use href="#i-arrow"/></svg></a></li>@endforeach
      </ul>
    </nav>
    @endif
  </aside>
</div>

@if(!$faqsInBody)
  @include('site.parts.faq', ['faqs' => $faqs, 'title' => $service->title . ' FAQs', 'eyebrow' => 'Questions patients ask'])
@endif

@if($related->count())
<section class="section section--tint">
  <div class="wrap">
    <div class="section-head">
      <div><p class="eyebrow">You may also like</p><h2 class="h2">Related treatments</h2></div>
      <a href="{{ $group['url'] }}" class="btn btn-outline">All {{ strtolower($group['short']) }}</a>
    </div>
    <div class="card-grid card-grid--3">
      @foreach($related->take(3) as $s) @include('site.parts.service-card', ['s' => $s]) @endforeach
    </div>
  </div>
</section>
@endif

@if($blogs->count())
<section class="section">
  <div class="wrap">
    <div class="section-head"><div><p class="eyebrow">Learn more</p><h2 class="h2">Related articles</h2></div></div>
    <div class="card-grid card-grid--3">
      @foreach($blogs as $b) @include('site.parts.blog-card', ['b' => $b]) @endforeach
    </div>
  </div>
</section>
@endif

@include('site.parts.book-section', ['selected' => $service->title, 'title' => 'Book your ' . $service->title . ' consultation'])
@endsection
