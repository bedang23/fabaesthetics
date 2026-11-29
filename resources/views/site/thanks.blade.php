@extends('layouts.site')
@section('body_class', 'page-thanks')
@php $c = $clinic; $wa = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode($c['whatsapp_text']); @endphp

@section('content')
<section class="section thanks">
  <div class="wrap wrap--narrow center">
    <span class="thanks-icon"><svg class="i"><use href="#i-check"/></svg></span>
    <p class="eyebrow">Request received</p>
    <h1 class="h1">Thank you for contacting us</h1>
    <p class="lead">Our team will get back to you soon to confirm your consultation with Dr. Samreen Khan. For a faster response, call or WhatsApp us.</p>
    <div class="hero-actions center-actions">
      <a href="tel:{{ $c['phone'] }}" class="btn btn-primary"><svg class="i"><use href="#i-phone"/></svg> {{ $c['phone_display'] }}</a>
      <a href="{{ $wa }}" class="btn btn-ghost" target="_blank" rel="noopener"><svg class="i"><use href="#i-whatsapp"/></svg> WhatsApp</a>
    </div>
    <ol class="steps">
      <li><strong>We call you</strong><span>to understand your concern and fix a slot.</span></li>
      <li><strong>Consultation</strong><span>Dr. Samreen assesses your skin or hair.</span></li>
      <li><strong>Your plan</strong><span>A personalised treatment plan and clear quote.</span></li>
    </ol>
    <p><a href="{{ url('services') }}" class="link-more">Explore treatments while you wait <svg class="i"><use href="#i-arrow"/></svg></a></p>
  </div>
</section>
@endsection

@push('scripts')
@include('partials.conversion')
@endpush
