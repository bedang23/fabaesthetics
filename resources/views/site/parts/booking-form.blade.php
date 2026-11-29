{{-- Lead form. Params: $action (route), $formId, $selected (treatment title, optional), $compact (bool) --}}
@php
  $selected = old('treatment', $selected ?? '');
  $formId = $formId ?? 'book';
@endphp
<form method="post" action="{{ $action ?? route('contact.submit') }}" class="lead-form {{ !empty($compact) ? 'lead-form--compact' : '' }}" data-lead="{{ $formId }}" novalidate>
  @csrf
  @include('partials.lead-hidden')
  @if($errors->any() && old('_form') === $formId)
    <div class="form-alert" role="alert">
      <strong>Please check the form:</strong>
      <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif
  <input type="hidden" name="_form" value="{{ $formId }}">
  <div class="field">
    <label for="{{ $formId }}-name">Full name</label>
    <input id="{{ $formId }}-name" name="name" type="text" autocomplete="name" required maxlength="120" value="{{ old('_form') === $formId ? old('name') : '' }}" placeholder="Your name">
  </div>
  <div class="field">
    <label for="{{ $formId }}-phone">Phone / WhatsApp</label>
    <input id="{{ $formId }}-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" pattern="[0-9+\-\s()]{8,20}" value="{{ old('_form') === $formId ? old('phone') : '' }}" placeholder="+91 98XXX XXXXX">
  </div>
  <div class="field">
    <label for="{{ $formId }}-email">Email <span class="opt">(optional)</span></label>
    <input id="{{ $formId }}-email" name="email" type="email" autocomplete="email" maxlength="150" value="{{ old('_form') === $formId ? old('email') : '' }}" placeholder="you@example.com">
  </div>
  <div class="field">
    <label for="{{ $formId }}-treatment">Treatment of interest</label>
    <select id="{{ $formId }}-treatment" name="treatment">
      <option value="">Not sure yet</option>
      @php $m = config('menu'); $mBy = collect($m['services'])->groupBy('cat'); @endphp
      <optgroup label="Signature">
        @foreach($m['signature'] as $t)
          <option value="{{ $t['name'] }}" @selected($selected === $t['name'])>{{ $t['name'] }}</option>
        @endforeach
      </optgroup>
      @foreach($m['categories'] as $key => $cat)
        @if($mBy->has($key))
        <optgroup label="{{ $cat['label'] }}">
          @foreach($mBy[$key] as $it)
            <option value="{{ $it['name'] }}" @selected($selected === $it['name'])>{{ $it['name'] }}</option>
          @endforeach
        </optgroup>
        @endif
      @endforeach
      @if($selected !== '' && !collect($m['services'])->pluck('name')->merge(collect($m['signature'])->pluck('name'))->contains($selected))
        <option value="{{ $selected }}" selected>{{ $selected }}</option>
      @endif
    </select>
  </div>
  @if(empty($compact))
  <div class="field field-full">
    <label for="{{ $formId }}-message">Your concern <span class="opt">(optional)</span></label>
    <textarea id="{{ $formId }}-message" name="message" rows="3" maxlength="3000" placeholder="Tell us briefly about your skin or hair concern">{{ old('_form') === $formId ? old('message') : '' }}</textarea>
  </div>
  @endif
  <button type="submit" class="btn btn-primary btn-block">Request a call back <svg class="i"><use href="#i-arrow"/></svg></button>
  <p class="form-note"><svg class="i"><use href="#i-check"/></svg> We call back within working hours. Your details stay private.</p>
</form>
