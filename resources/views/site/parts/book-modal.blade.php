{{-- Booking pop-up opened by any [data-book] link (optionally with data-treatment) --}}
<dialog class="book-modal" id="book-modal" aria-labelledby="book-modal-title">
  <div class="book-modal-in">
    <button type="button" class="book-modal-close" aria-label="Close" data-modal-close><svg class="i"><use href="#i-close"/></svg></button>
    <div class="book-modal-side">
      <img src="{{ asset(config('menu.logos.' . config('menu.theme') . '.modal')) }}" alt="" width="220" height="94">
      <p>Personal, doctor-led care with Dr. Samreen Khan in Andheri West, Mumbai.</p>
      <a href="tel:{{ $clinic['phone'] }}"><svg class="i"><use href="#i-phone"/></svg> {{ $clinic['phone_display'] }}</a>
    </div>
    <div class="book-modal-form">
      <p class="eyebrow">Book an appointment</p>
      <h2 class="h3" id="book-modal-title">Request a consultation</h2>
      @include('site.parts.booking-form', ['formId' => 'modal', 'compact' => true])
    </div>
  </div>
</dialog>
