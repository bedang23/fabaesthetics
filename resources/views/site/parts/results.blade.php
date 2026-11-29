{{-- Before/after gallery. Params: $items (config before_after rows), $title, $id --}}
@if(!empty($items) && count($items))
<section class="section results" id="{{ $id ?? 'results' }}" aria-labelledby="{{ $id ?? 'results' }}-title">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">Real results</p>
        <h2 class="h2" id="{{ $id ?? 'results' }}-title">{{ $title ?? 'Before & after gallery' }}</h2>
      </div>
      <p class="muted">Genuine outcomes from treatments performed at Fab Aesthetics. Tap any image to view it larger.</p>
    </div>
    <div class="results-grid">
      @foreach($items as $item)
        @php $svc = \App\Support\Catalog::findBySlug($item['service']); @endphp
        <figure class="result">
          <button type="button" class="result-zoom" data-lightbox="{{ \App\Support\Img::url($item['image'], 1600) }}" data-caption="{{ $item['title'] }} — before & after at Fab Aesthetics" aria-label="Enlarge {{ $item['title'] }} before and after">
            {!! \App\Support\Img::tag($item['image'], $item['title'] . ' before and after treatment at Fab Aesthetics, Mumbai', '(min-width: 1000px) 30vw, (min-width: 600px) 45vw, 90vw', ['max' => 800]) !!}
          </button>
          <figcaption>
            <span>{{ $item['title'] }}</span>
            @if($svc)<a href="{{ $svc->url }}">View treatment <svg class="i"><use href="#i-arrow"/></svg></a>@endif
          </figcaption>
        </figure>
      @endforeach
    </div>
    <p class="fine">Individual results vary from person to person.</p>
  </div>
</section>
@endif
