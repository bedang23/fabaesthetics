{{-- Fired on /form-success only: GA4 lead event + Google Ads conversion (when a label is configured). --}}
@php $t = config('clinic.tracking'); @endphp
@if(!empty($lead))
<script>
  window.addEventListener('load', function () {
    if (typeof gtag !== 'function') return;
    gtag('event', 'generate_lead', { form_type: @json($lead), currency: 'INR', value: 1 });
    @if($t['google_ads'] && $t['ads_conversion_label'])
    gtag('event', 'conversion', { send_to: '{{ $t['google_ads'] }}/{{ $t['ads_conversion_label'] }}' });
    @endif
  });
</script>
@endif
