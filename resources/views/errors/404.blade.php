@php
  $seo = (new \App\Support\Seo('Page not found | Fab Aesthetics', 'The page you were looking for could not be found.', url()->current()))->noindex();
@endphp
@extends('layouts.site')
@section('body_class', 'page-404')

@section('content')
<section class="section thanks">
  <div class="wrap wrap--narrow center">
    <p class="eyebrow">Error 404</p>
    <h1 class="h1">We couldn’t find that page</h1>
    <p class="lead">It may have moved. Try one of our treatment areas below, or get in touch and we’ll help.</p>
    <div class="group-grid">
      @foreach($navGroups as $g)
        <a href="{{ $g['url'] }}" class="group-card"><span class="group-card-name">{{ $g['name'] }}</span><span class="group-card-count">{{ $g['services']->count() }} treatments</span></a>
      @endforeach
    </div>
    <div class="hero-actions center-actions">
      <a href="{{ url('/') }}" class="btn btn-primary">Go to home page</a>
      <a href="{{ url('contact-us') }}" class="btn btn-outline">Contact us</a>
    </div>
  </div>
</section>
@endsection
