{{-- Params: $faqs [['q','a']], $title, $eyebrow, $id --}}
@if(!empty($faqs))
<section class="section faq-section" id="{{ $id ?? 'faq' }}" aria-labelledby="{{ $id ?? 'faq' }}-title">
  <div class="wrap faq-grid">
    <div class="faq-intro">
      <p class="eyebrow">{{ $eyebrow ?? 'Good to know' }}</p>
      <h2 class="h2" id="{{ $id ?? 'faq' }}-title">{{ $title ?? 'Frequently asked questions' }}</h2>
      <p class="muted">Still have a question? Our team is happy to help.</p>
      <a href="tel:{{ $clinic['phone'] }}" class="btn btn-outline"><svg class="i"><use href="#i-phone"/></svg> {{ $clinic['phone_display'] }}</a>
    </div>
    <div class="accordion">
      @foreach($faqs as $i => $f)
        <details @if($i === 0) open @endif>
          <summary>{{ $f['q'] }}<span class="acc-icon" aria-hidden="true"></span></summary>
          <div class="acc-body"><p>{!! nl2br(e($f['a'])) !!}</p></div>
        </details>
      @endforeach
    </div>
  </div>
</section>
@endif
