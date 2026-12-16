@extends('layouts.site')
@section('body_class', 'page-blog')
@php $c = $clinic; $shareUrl = rawurlencode($blog->url); $shareText = rawurlencode($blog->title); @endphp

@push('preload')
@if($blog->image_path)
<link rel="preload" as="image" imagesrcset="{{ \App\Support\Img::srcset($blog->image_path, 1600) }}" imagesizes="(min-width: 1100px) 1040px, 92vw" fetchpriority="high">
@endif
@endpush

@section('content')
<article>
  <header class="post-header">
    <div class="wrap wrap--narrow">
      @include('site.parts.breadcrumbs')
      <p class="eyebrow"><a href="{{ $blog->category_url }}">{{ $blog->category_label }}</a></p>
      <h1 class="h1">{{ $blog->title }}</h1>
      <p class="post-meta">
        <span>By <a href="{{ url('about') }}">{{ $blog->author }}</a></span>
        <span><time datetime="{{ optional($blog->created_at)->toDateString() }}">{{ optional($blog->created_at)->format('F d, Y') }}</time></span>
        @if($blog->updated_at && $blog->created_at && $blog->updated_at->gt($blog->created_at->copy()->addDay()))
          <span>Updated <time datetime="{{ $blog->updated_at->toDateString() }}">{{ $blog->updated_at->format('M d, Y') }}</time></span>
        @endif
        <span>{{ $blog->reading_time }} min read</span>
      </p>
    </div>
    <div class="wrap post-cover">
      {!! \App\Support\Img::tag($blog->image_path, $blog->image_alt_text, '(min-width: 1100px) 1040px, 92vw', ['priority' => true, 'max' => 1600]) !!}
    </div>
  </header>

  <div class="wrap article-layout">
    <div class="article-main">
      @if(count($content['toc']) > 2)
        <details class="toc" open>
          <summary>In this article</summary>
          <ol>@foreach($content['toc'] as $t)<li><a href="#{{ $t['id'] }}">{{ $t['text'] }}</a></li>@endforeach</ol>
        </details>
      @endif

      <div class="prose">{!! $content['html'] !!}</div>

      <div class="share">
        <span>Share this article</span>
        <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><svg class="i"><use href="#i-whatsapp"/></svg></a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><svg class="i"><use href="#i-facebook"/></svg></a>
      </div>

      <aside class="author-box" aria-label="About the author">
        {!! \App\Support\Img::tag($c['doctor']['headshot'], $c['doctor']['name'], '96px', ['max' => 480, 'class' => 'author-img']) !!}
        <div>
          <p class="author-label">Written by</p>
          <p class="author-name"><a href="{{ url('about') }}">{{ $blog->author }}</a></p>
          @if($blog->reviewed_by)<p class="muted small">Medically reviewed by {{ $blog->reviewed_by }}</p>@endif
          <p class="muted">{{ $c['doctor']['short'] }}</p>
        </div>
      </aside>
    </div>

    <aside class="article-side">
      <div class="side-card side-sticky">
        <p class="side-title">Talk to Dr. Samreen Khan</p>
        <p class="muted small">Have a question about this topic? Book a consultation at our Andheri West clinic.</p>
        @include('site.parts.booking-form', ['formId' => 'side', 'compact' => true])
      </div>
      @if($services->count())
      <nav class="side-card" aria-label="Treatments mentioned">
        <p class="side-title">Treatments in this article</p>
        <ul class="side-links">
          @foreach($services as $s)<li><a href="{{ $s->url }}">{{ $s->title }} <svg class="i"><use href="#i-arrow"/></svg></a></li>@endforeach
        </ul>
      </nav>
      @endif
    </aside>
  </div>
</article>

@if(!$faqsInBody)
  @include('site.parts.faq', ['faqs' => $faqs, 'eyebrow' => 'Questions readers ask'])
@endif

@if($related->count())
<section class="section section--tint">
  <div class="wrap">
    <div class="section-head">
      <div><p class="eyebrow">Keep reading</p><h2 class="h2">Related articles</h2></div>
      <a href="{{ route('blog.list') }}" class="btn btn-outline">All articles</a>
    </div>
    <div class="card-grid card-grid--3">
      @foreach($related as $b) @include('site.parts.blog-card', ['b' => $b]) @endforeach
    </div>
  </div>
</section>
@endif

@include('site.parts.book-section')
@endsection
