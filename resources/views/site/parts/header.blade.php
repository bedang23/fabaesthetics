@php
  $c = $clinic;
  $lg = config('menu.logos.' . config('menu.theme'));
  $menu = config('menu');
  $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['whatsapp_text']);
  $byCat = collect($menu['services'])->groupBy('cat');
  $itemUrl = function ($item) {
      $svc = $item['slug'] ? \App\Support\Catalog::findBySlug($item['slug']) : null;
      return $svc ? $svc->url : url('services') . '#t-' . \Illuminate\Support\Str::slug($item['name']);
  };
  $isTreatments = request()->is('services*');
@endphp
<div class="topbar">
  <div class="wrap topbar-in">
    <div class="topbar-links">
      <a href="tel:{{ $c['phone'] }}"><svg class="i"><use href="#i-phone"/></svg> {{ $c['phone_display'] }}</a>
      <a href="mailto:{{ $c['email'] }}" class="hide-sm"><svg class="i"><use href="#i-mail"/></svg> {{ $c['email'] }}</a>
    </div>
    <span class="topbar-social">
      <a href="{{ $c['social']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><svg class="i"><use href="#i-instagram"/></svg></a>
      <a href="{{ $c['social']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><svg class="i"><use href="#i-facebook"/></svg></a>
      <a href="{{ $c['social']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><svg class="i"><use href="#i-youtube"/></svg></a>
    </span>
  </div>
</div>

<header class="site-header" data-header>
  <div class="wrap header-in">
    <a href="{{ url('/') }}" class="brand" aria-label="Fab Aesthetics by Dr Samreen Khan — home">
      <img src="{{ asset($lg['header']) }}" alt="Fab Aesthetics by Dr Samreen Khan" width="165" height="70">
    </a>

    <nav class="nav" aria-label="Main">
      <ul class="nav-list">
        <li><a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Home</a></li>
        <li><a href="{{ url('about') }}" @if(request()->is('about')) aria-current="page" @endif>About</a></li>
        <li class="has-mega">
          <a href="{{ url('services') }}" class="mega-trigger" aria-haspopup="true" aria-expanded="false" @if($isTreatments) aria-current="page" @endif>Treatments <svg class="i i-sm"><use href="#i-chevron"/></svg></a>
          <div class="mega" role="region" aria-label="Treatments menu">
            <div class="wrap mega-in">
              <div class="mega-col mega-col--feature">
                <p class="mega-head">Signature</p>
                <ul>
                  @foreach($menu['signature'] as $t)
                    @php $svc = \App\Support\Catalog::findBySlug($t['slug']); @endphp
                    <li><a href="{{ $svc ? $svc->url : url('services') }}">{{ $t['name'] }}</a></li>
                  @endforeach
                </ul>
                <a href="{{ url('services') }}" class="mega-more">View all treatments →</a>
              </div>
              @foreach($menu['categories'] as $key => $cat)
                @if($byCat->has($key))
                <div class="mega-col">
                  <a class="mega-head" href="{{ url('services') }}#{{ $key }}"><svg class="i"><use href="#i-{{ $cat['icon'] }}"/></svg> {{ $cat['label'] }}</a>
                  <ul>
                    @foreach($byCat[$key] as $item)
                      <li><a href="{{ $itemUrl($item) }}">{{ $item['name'] }}</a></li>
                    @endforeach
                  </ul>
                </div>
                @endif
              @endforeach
            </div>
          </div>
        </li>
        <li><a href="{{ url('/') }}#services">Services</a></li>
        <li><a href="{{ route('blog.list') }}" @if(request()->is('blogs*')) aria-current="page" @endif>Blog</a></li>
        <li><a href="{{ url('contact-us') }}" @if(request()->is('contact-us')) aria-current="page" @endif>Contact</a></li>
      </ul>
    </nav>

    <div class="header-cta">
      <a href="#book" class="btn btn-gold btn-sm" data-book>Book a Consultation</a>
      <button class="menu-btn" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="drawer" data-menu-open><svg class="i"><use href="#i-menu"/></svg></button>
    </div>
  </div>
</header>

{{-- Mobile drawer --}}
<div class="drawer" id="drawer" hidden>
  <div class="drawer-panel" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="drawer-top">
      <img src="{{ asset($lg['header']) }}" alt="Fab Aesthetics" width="130" height="55">
      <button class="menu-btn" type="button" aria-label="Close menu" data-menu-close><svg class="i"><use href="#i-close"/></svg></button>
    </div>
    <nav aria-label="Mobile">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('about') }}">About Dr. Samreen Khan</a>
      <details>
        <summary>Treatments <svg class="i"><use href="#i-chevron"/></svg></summary>
        @foreach($menu['categories'] as $key => $cat)
          @if($byCat->has($key))
          <details class="sub">
            <summary>{{ $cat['label'] }} <svg class="i"><use href="#i-chevron"/></svg></summary>
            @foreach($byCat[$key] as $item)
              <a href="{{ $itemUrl($item) }}">{{ $item['name'] }}</a>
            @endforeach
          </details>
          @endif
        @endforeach
        <a href="{{ url('services') }}" class="sub-all">View all treatments</a>
      </details>
      <a href="{{ route('blog.list') }}">Blog</a>
      <a href="{{ url('contact-us') }}">Contact</a>
    </nav>
    <div class="drawer-actions">
      <a href="tel:{{ $c['phone'] }}" class="btn btn-line-dark"><svg class="i"><use href="#i-phone"/></svg> Call</a>
      <a href="{{ $wa }}" class="btn btn-gold" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> WhatsApp</a>
    </div>
  </div>
</div>
