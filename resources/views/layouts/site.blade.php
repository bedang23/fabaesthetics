<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="{{ config('menu.theme') === 'brand' ? '#671C32' : '#2B1E15' }}">
@include('partials.seo')
<link rel="preload" href="{{ asset('d5/fonts/cormorant-garamond-normal-500.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('d5/fonts/jost-normal-400.woff2') }}" as="font" type="font/woff2" crossorigin>
@stack('preload')
<link rel="stylesheet" href="{{ asset('d5/css/fonts.css') }}?v={{ @filemtime(public_path('d5/css/fonts.css')) }}">
<link rel="stylesheet" href="{{ asset('d5/css/site.css') }}?v={{ @filemtime(public_path('d5/css/site.css')) }}">
@if(config('menu.theme') === 'brand')
<link rel="preload" href="{{ asset('d5/fonts/brand/gambetta-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('d5/fonts/brand/inter-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('d5/css/brand.css') }}?v={{ @filemtime(public_path('d5/css/brand.css')) }}">
@endif
@stack('styles')
</head>
<body class="@yield('body_class')">
<a class="skip-link" href="#main">Skip to content</a>
@include('site.parts.icons')

@hasSection('minimal_header')
  @yield('minimal_header')
@else
  @include('site.parts.header')
@endif

<main id="main">
  @yield('content')
</main>

@hasSection('minimal_footer')
  @yield('minimal_footer')
@else
  @include('site.parts.footer')
@endif

@include('site.parts.action-bar')
@include('site.parts.lightbox')
@include('site.parts.book-modal')

<script src="{{ asset('d5/js/site.js') }}?v={{ @filemtime(public_path('d5/js/site.js')) }}" defer></script>
@include('partials.tracking')
@stack('scripts')
</body>
</html>
