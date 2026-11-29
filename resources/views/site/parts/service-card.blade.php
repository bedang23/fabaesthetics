{{-- Param: $s (Service), $heading (h2|h3) --}}
@php $h = $heading ?? 'h3'; @endphp
<article class="t-card">
  <a href="{{ $s->url }}" class="t-card-link">
    <div class="t-card-media">
      {!! \App\Support\Img::tag($s->image_path, $s->image_alt_text, '(min-width: 1100px) 22vw, (min-width: 700px) 33vw, 50vw', ['max' => 800]) !!}
    </div>
    <div class="t-card-body">
      <{{ $h }} class="t-card-title">{{ $s->title }}</{{ $h }}>
      <p>{{ \Illuminate\Support\Str::limit($s->summary, 95) }}</p>
      <span class="t-card-more">Explore <svg class="i"><use href="#i-arrow"/></svg></span>
    </div>
  </a>
</article>
