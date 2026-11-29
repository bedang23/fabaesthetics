{{-- Hidden attribution + anti-spam fields for every lead form (filled by partials/tracking). --}}
@include('partials.antispam')
<input type="hidden" name="page_url" value="{{ url()->current() }}">
<input type="hidden" name="utm_source" value="">
<input type="hidden" name="utm_medium" value="">
<input type="hidden" name="utm_campaign" value="">
