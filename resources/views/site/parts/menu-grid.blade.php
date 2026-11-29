{{-- Client's treatment menu as a filterable grid. Params: $h (heading tag for card titles, default h3) --}}
@php
  $menu = config('menu');
  $h = $h ?? 'h3';
  $counts = collect($menu['services'])->countBy('cat');
@endphp
<div class="menu" data-menu-filter>
  <div class="menu-chips" role="toolbar" aria-label="Filter treatments">
    <button type="button" class="chip is-active" data-filter="all" aria-pressed="true">All <span>{{ count($menu['services']) }}</span></button>
    @foreach($menu['categories'] as $key => $cat)
      <button type="button" class="chip" data-filter="{{ $key }}" aria-pressed="false">{{ $cat['label'] }} <span>{{ $counts[$key] ?? 0 }}</span></button>
    @endforeach
  </div>

  <ul class="menu-grid">
    @foreach($menu['services'] as $i => $item)
      @php
        $svc = $item['slug'] ? \App\Support\Catalog::findBySlug($item['slug']) : null;
        $cat = $menu['categories'][$item['cat']];
        $anchor = 't-' . \Illuminate\Support\Str::slug($item['name']);
      @endphp
      <li class="m-card" data-cat="{{ $item['cat'] }}" id="{{ $anchor }}">
        <span class="m-card-ico" aria-hidden="true"><svg class="i"><use href="#i-{{ $cat['icon'] }}"/></svg></span>
        <p class="m-card-cat">{{ $cat['label'] }}</p>
        <{{ $h }} class="m-card-title">{{ $item['name'] }}</{{ $h }}>
        <p class="m-card-text">{{ $item['text'] }}</p>
        <div class="m-card-actions">
          @if($svc)
            <a href="{{ $svc->url }}" class="m-link">Know more <svg class="i"><use href="#i-arrow"/></svg></a>
          @endif
          <a href="#book" class="m-link m-link--book" data-book data-treatment="{{ $item['name'] }}">Book <svg class="i"><use href="#i-calendar"/></svg></a>
        </div>
      </li>
    @endforeach
    <li class="m-cta">
      <p class="eyebrow eyebrow-light">Not sure what you need?</p>
      <p class="m-cta-title">Let Dr. Samreen design a plan for your skin.</p>
      <a href="#book" class="btn btn-gold btn-sm" data-book>Book a consultation</a>
    </li>
  </ul>
</div>
