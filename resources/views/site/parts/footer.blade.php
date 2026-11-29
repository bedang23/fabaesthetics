@php $c = $clinic; $a = $c['address']; $lg = config('menu.logos.' . config('menu.theme')); @endphp
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <img src="{{ asset($lg['footer']) }}" alt="Fab Aesthetics by Dr Samreen Khan" width="190" height="80" loading="lazy" class="footer-logo">
      <p>Your journey to great skin begins here. Advanced skin, hair and aesthetic treatments led by Dr. Samreen Khan — Gold Medalist (MUHS) and internationally trained aesthetic cosmetologist.</p>
      <div class="footer-rating">
        <span class="stars" aria-hidden="true">@for($i=0;$i<5;$i++)<svg class="i"><use href="#i-star"/></svg>@endfor</span>
        <span><strong>{{ $c['rating']['value'] }}</strong> from {{ $c['rating']['count'] }}+ Google reviews</span>
      </div>
      <div class="social">
        <a href="{{ $c['social']['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><svg class="i"><use href="#i-instagram"/></svg></a>
        <a href="{{ $c['social']['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><svg class="i"><use href="#i-facebook"/></svg></a>
        <a href="{{ $c['social']['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"><svg class="i"><use href="#i-youtube"/></svg></a>
      </div>
    </div>

    <nav class="footer-col" aria-label="Treatments">
      <h2 class="footer-title">Treatments</h2>
      <ul>
        @foreach(config('menu.categories') as $key => $cat)
          <li><a href="{{ url('services') }}#{{ $key }}">{{ $cat['label'] }}</a></li>
        @endforeach
      </ul>
    </nav>

    <nav class="footer-col" aria-label="Signature treatments">
      <h2 class="footer-title">Signature</h2>
      <ul>
        @foreach(config('menu.signature') as $t)
          @php $s = \App\Support\Catalog::findBySlug($t['slug']); @endphp
          @if($s)<li><a href="{{ $s->url }}">{{ $t['name'] }} in Mumbai</a></li>@endif
        @endforeach
        <li><a href="{{ url('services') }}">All treatments</a></li>
      </ul>
    </nav>

    <div class="footer-col">
      <h2 class="footer-title">Visit the clinic</h2>
      <address>
        <strong>{{ $c['legal_name'] }}</strong><br>
        {{ $a['line1'] }},<br>{{ $a['line2'] }}, {{ $a['locality'] }},<br>{{ $a['city'] }} {{ $a['postcode'] }}
      </address>
      <ul class="footer-contact">
        <li><a href="tel:{{ $c['phone'] }}"><svg class="i"><use href="#i-phone"/></svg> {{ $c['phone_display'] }}</a></li>
        <li><a href="mailto:{{ $c['email'] }}"><svg class="i"><use href="#i-mail"/></svg> {{ $c['email'] }}</a></li>
        <li><a href="{{ $c['map_link'] }}" target="_blank" rel="noopener"><svg class="i"><use href="#i-pin"/></svg> Get directions</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="wrap footer-bottom-in">
      <p>© {{ date('Y') }} {{ $c['legal_name'] }}. All rights reserved.</p>
      <p><a href="{{ url('about') }}">About</a> · <a href="{{ route('blog.list') }}">Blog</a> · <a href="{{ url('contact-us') }}">Contact</a> · <a href="{{ url('sitemap.xml') }}">Sitemap</a></p>
    </div>
    <div class="wrap"><p class="footer-disclaimer">Results vary from person to person. Treatments are recommended only after an in-person consultation.</p></div>
  </div>
</footer>
