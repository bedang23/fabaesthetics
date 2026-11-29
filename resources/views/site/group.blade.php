@extends('layouts.site')
@section('body_class', 'page-group')

@section('content')
@include('site.parts.page-header', [
  'eyebrow' => 'Treatments',
  'title' => $group['name'] . ' in Andheri West, Mumbai',
  'lead' => $group['blurb'],
  'image' => $group['image'],
])

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">{{ $group['services']->count() }} treatments</p>
        <h2 class="h2">Choose a treatment</h2>
      </div>
      <p class="muted">Every plan starts with a consultation with Dr. Samreen Khan to assess your concern and recommend the right treatment, number of sessions and aftercare.</p>
    </div>
    <div class="card-grid card-grid--4">
      @foreach($group['services'] as $s)
        @include('site.parts.service-card', ['s' => $s])
      @endforeach
    </div>
  </div>
</section>

@include('site.parts.results', ['items' => $results, 'title' => 'Results with ' . strtolower($group['short'])])

@if($blogs->count())
<section class="section section--tint">
  <div class="wrap">
    <div class="section-head">
      <div><p class="eyebrow">Learn more</p><h2 class="h2">Related articles</h2></div>
      <a href="{{ route('blog.list') }}" class="btn btn-outline">All articles</a>
    </div>
    <div class="card-grid card-grid--3">
      @foreach($blogs as $b) @include('site.parts.blog-card', ['b' => $b]) @endforeach
    </div>
  </div>
</section>
@endif

<section class="section">
  <div class="wrap">
    <div class="section-head center"><p class="eyebrow">Explore more</p><h2 class="h2">Other treatment areas</h2></div>
    <div class="group-grid">
      @foreach($groups->where('key', '!=', $group['key']) as $g)
        <a href="{{ $g['url'] }}" class="group-card"><span class="group-card-name">{{ $g['name'] }}</span><span class="group-card-count">{{ $g['services']->count() }} treatments</span></a>
      @endforeach
    </div>
  </div>
</section>

@include('site.parts.book-section', ['title' => 'Book your ' . strtolower($group['short']) . ' consultation'])
@endsection
