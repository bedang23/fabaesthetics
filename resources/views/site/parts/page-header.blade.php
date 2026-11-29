{{-- Params: $title (H1), $eyebrow, $lead, $image (optional) — breadcrumbs come from $seo --}}
<section class="page-header {{ !empty($image) ? 'page-header--image' : '' }}">
  @if(!empty($image))
    <div class="page-header-bg">{!! \App\Support\Img::tag($image, '', '100vw', ['priority' => true, 'max' => 1600]) !!}</div>
  @endif
  <div class="wrap page-header-in">
    @include('site.parts.breadcrumbs')
    @if(!empty($eyebrow))<p class="eyebrow">{{ $eyebrow }}</p>@endif
    <h1 class="h1">{{ $title }}</h1>
    @if(!empty($lead))<p class="lead">{{ $lead }}</p>@endif
    {{ $slot ?? '' }}
  </div>
</section>
