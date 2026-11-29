{{-- Param: $b (Blog), $heading, $large --}}
@php $h = $heading ?? 'h3'; @endphp
<article class="b-card {{ !empty($large) ? 'b-card--large' : '' }}">
  <a href="{{ $b->url }}" class="b-card-media" tabindex="-1" aria-hidden="true">
    {!! \App\Support\Img::tag($b->image_path, $b->image_alt_text, !empty($large) ? '(min-width: 900px) 60vw, 100vw' : '(min-width: 1100px) 30vw, (min-width: 700px) 45vw, 100vw', ['max' => !empty($large) ? 1200 : 800]) !!}
  </a>
  <div class="b-card-body">
    <p class="meta"><a href="{{ $b->category_url }}" class="tag">{{ $b->category_label }}</a> <time datetime="{{ optional($b->created_at)->toDateString() }}">{{ optional($b->created_at)->format('M d, Y') }}</time></p>
    <{{ $h }} class="b-card-title"><a href="{{ $b->url }}">{{ $b->title }}</a></{{ $h }}>
    <p>{{ \Illuminate\Support\Str::limit($b->summary, !empty($large) ? 200 : 120) }}</p>
    <a href="{{ $b->url }}" class="link-more" aria-label="Read more: {{ $b->title }}">Read article <svg class="i"><use href="#i-arrow"/></svg></a>
  </div>
</article>
