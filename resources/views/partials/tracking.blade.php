{{--
  Analytics + lead attribution (shared by every layout, placed before </body>).
  - GA4 + Google Ads tags (loaded async, never blocking render)
  - Stores utm_* / gclid from the landing URL for the session and copies them into lead forms
  - Sends GA4 events for phone, WhatsApp, directions and form submits so every lead channel is measurable
--}}
@php $t = config('clinic.tracking'); @endphp
<script>
  // gtag.js is fetched after the page has loaded so it never competes with content (events queue in dataLayer meanwhile)
  window.addEventListener('load', function () {
    setTimeout(function () {
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id={{ $t['ga4'] }}';
      document.head.appendChild(s);
    }, 0);
  });
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{{ $t['ga4'] }}');
  @if($t['google_ads']) gtag('config', '{{ $t['google_ads'] }}'); @endif

  (function () {
    var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'gclid'];
    var store = {};
    try { store = JSON.parse(sessionStorage.getItem('fab_utm') || '{}'); } catch (e) {}
    var params = new URLSearchParams(location.search), found = false;
    keys.forEach(function (k) { if (params.get(k)) { store[k] = params.get(k).slice(0, 180); found = true; } });
    if (params.get('gclid') && !store.utm_source) { store.utm_source = 'google'; store.utm_medium = 'cpc'; }
    if (found) { try { sessionStorage.setItem('fab_utm', JSON.stringify(store)); } catch (e) {} }

    function fill() {
      document.querySelectorAll('form[data-lead]').forEach(function (f) {
        ['utm_source', 'utm_medium', 'utm_campaign'].forEach(function (k) {
          var el = f.querySelector('input[name="' + k + '"]');
          if (el && store[k]) el.value = store[k];
        });
        var page = f.querySelector('input[name="page_url"]');
        if (page) page.value = location.href.split('#')[0];
        f.addEventListener('submit', function () {
          gtag('event', 'generate_lead_attempt', { form_id: f.getAttribute('data-lead'), page_location: location.href });
        });
      });
    }
    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fill) : fill();

    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[href]');
      if (!a) return;
      var href = a.getAttribute('href');
      if (href.indexOf('tel:') === 0) gtag('event', 'click_to_call', { link_url: href, page_location: location.href });
      else if (href.indexOf('wa.me') > -1 || href.indexOf('whatsapp') > -1) gtag('event', 'whatsapp_click', { page_location: location.href });
      else if (href.indexOf('maps.app.goo.gl') > -1 || href.indexOf('google.com/maps') > -1) gtag('event', 'get_directions', { page_location: location.href });
    });
  })();
</script>
