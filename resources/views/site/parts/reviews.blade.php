@php $r = $clinic['rating']; $testimonialVideo = collect($clinic['videos'])->firstWhere('id', 'raC-DvuEaj4'); @endphp
<section class="section reviews" aria-labelledby="reviews-title">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Client testimonials</p>
      <h2 class="h2" id="reviews-title">Loved by our clients</h2>
      <p class="muted">Having successfully treated patients for more than a decade, we would like to share what our clients say about us.</p>
    </div>
    <div class="reviews-grid">
      <div class="rating-card">
        <p class="rating-score">{{ $r['value'] }}</p>
        <span class="stars" aria-hidden="true">@for($i=0;$i<5;$i++)<svg class="i"><use href="#i-star"/></svg>@endfor</span>
        <p>Based on <strong>{{ $r['count'] }}+</strong> {{ $r['source'] }} reviews</p>
        <a href="{{ $clinic['map_link'] }}" class="link-more" target="_blank" rel="noopener">Read all reviews on Google <svg class="i"><use href="#i-arrow"/></svg></a>
      </div>
      @foreach($clinic['reviews'] as $rev)
        <blockquote class="review-card">
          <svg class="i quote-mark" aria-hidden="true"><use href="#i-quote"/></svg>
          <span class="stars stars-sm" aria-label="5 out of 5 stars">@for($i=0;$i<5;$i++)<svg class="i"><use href="#i-star"/></svg>@endfor</span>
          <p>{{ $rev['text'] }}</p>
          <footer><strong>{{ $rev['name'] }}</strong><span>{{ $rev['topic'] }} · Google review</span></footer>
        </blockquote>
      @endforeach
    </div>
    @if(!empty($withVideo) && $testimonialVideo)
      <div class="reviews-video">
        @include('site.parts.video', ['v' => $testimonialVideo, 'caption' => true])
      </div>
    @endif
  </div>
</section>
