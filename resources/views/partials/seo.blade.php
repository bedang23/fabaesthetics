{{-- Shared <head> SEO block. Expects $seo (App\Support\Seo). --}}
<title>{{ $seo->title }}</title>
<meta name="description" content="{{ $seo->description }}">
<meta name="robots" content="{{ $seo->robotsContent() }}">
<link rel="canonical" href="{{ $seo->canonical }}">
<link rel="alternate" hreflang="en-IN" href="{{ $seo->canonical }}">
<link rel="alternate" hreflang="x-default" href="{{ $seo->canonical }}">

<meta property="og:locale" content="en_IN">
<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:site_name" content="{{ config('clinic.name') }}">
<meta property="og:title" content="{{ $seo->title }}">
<meta property="og:description" content="{{ $seo->description }}">
<meta property="og:url" content="{{ $seo->canonical }}">
<meta property="og:image" content="{{ $seo->image }}">
<meta property="og:image:alt" content="{{ $seo->imageAlt ?: $seo->title }}">
@if($seo->published)<meta property="article:published_time" content="{{ $seo->published }}">@endif
@if($seo->modified)<meta property="article:modified_time" content="{{ $seo->modified }}">@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->title }}">
<meta name="twitter:description" content="{{ $seo->description }}">
<meta name="twitter:image" content="{{ $seo->image }}">

<meta name="geo.region" content="IN-MH">
<meta name="geo.placename" content="Andheri West, Mumbai">
<meta name="google-site-verification" content="{{ config('clinic.tracking.google_verification') }}">
<meta name="facebook-domain-verification" content="{{ config('clinic.tracking.facebook_verification') }}">

@include('partials.favicons')

{!! $seo->jsonLd() !!}
