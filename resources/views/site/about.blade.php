@extends('layouts.site')
@section('body_class', 'page-about')
@php $c = $clinic; $d = $c['doctor']; $vision = collect($c['videos'])->firstWhere('id', 'LuX8SFtAV70'); $story = collect($c['videos'])->firstWhere('id', 'a6hatTJIVKo'); @endphp

@section('content')
@include('site.parts.page-header', [
  'eyebrow' => 'About Fab Aesthetics',
  'title' => 'Meet Dr. Samreen Khan',
  'lead' => 'Gold Medalist and internationally trained aesthetic cosmetologist — the clinical head behind every treatment plan at Fab Aesthetics, Andheri West.',
])

<section class="section">
  <div class="wrap about-grid">
    <div class="about-photo">
      <div class="arch arch--tall">
        {!! \App\Support\Img::tag($d['image'], 'Dr. Samreen Khan, clinical head of Fab Aesthetics, Mumbai', '(min-width: 960px) 40vw, 92vw', ['priority' => true, 'class' => 'arch-img']) !!}
      </div>
    </div>
    <div class="about-copy prose">
      <p class="eyebrow">The founder</p>
      <h2 class="h2">A doctor-led approach to aesthetics</h2>
      <p>{{ $d['short'] }}</p>
      <p>{{ $d['long'] }}</p>
      <h3 class="h3">Credentials</h3>
      <ul class="check-list">
        @foreach($d['credentials'] as $cr)<li><svg class="i"><use href="#i-check"/></svg>{{ $cr }}</li>@endforeach
      </ul>
      <h3 class="h3">Areas of expertise</h3>
      <ul class="chips">
        @foreach($d['expertise'] as $ex)<li>{{ $ex }}</li>@endforeach
      </ul>
    </div>
  </div>
</section>

<section class="stats" aria-label="Fab Aesthetics in numbers">
  <div class="wrap">
    <p class="stats-quote">“A dedicated pursuit of excellence in dermatology, blending cutting-edge treatments with compassionate care to transform lives one skin at a time.”</p>
    <dl class="stats-grid">
      @foreach($c['stats'] as $st)<div><dt>{{ $st['label'] }}</dt><dd>{{ $st['value'] }}</dd></div>@endforeach
    </dl>
  </div>
</section>

<section class="section">
  <div class="wrap doctor-grid">
    <div class="doctor-copy">
      <p class="eyebrow">Our vision &amp; journey</p>
      <h2 class="h2">Personal care, advanced science</h2>
      <p>To provide personalized and advanced skincare solutions, enhancing the natural beauty and health of every patient. We provide a wide range of skincare and minimally invasive procedures, all performed to the highest of medical standards.</p>
      <p class="muted">Dr. Samreen routinely trains her team with renowned cosmetology dermatologists and surgeons, so every client benefits from current techniques and consistent care.</p>
      <a href="{{ url('services') }}" class="btn btn-outline">Explore treatments <svg class="i"><use href="#i-arrow"/></svg></a>
    </div>
    <div class="doctor-media">
      @include('site.parts.video', ['v' => $vision, 'caption' => true])
    </div>
  </div>
</section>

<section class="section team" aria-labelledby="team-title">
  <div class="wrap doctor-grid">
    <figure class="team-photo">
      {!! \App\Support\Img::tag($c['team_photo']['image'], $c['team_photo']['alt'], '(min-width: 960px) 46vw, 92vw', ['max' => 1600]) !!}
      <figcaption>{{ $c['team_photo']['caption'] }}</figcaption>
    </figure>
    <div class="doctor-copy">
      <p class="eyebrow">Our team</p>
      <h2 class="h2" id="team-title">The people who look after you</h2>
      <p>From your first call to your follow-up visit, you are looked after by Dr. Samreen's own team, trained by her and to her standards.</p>
      <a href="#book" class="btn btn-outline" data-book>Book a consultation <svg class="i"><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</section>

<section class="section clinic" aria-labelledby="clinic-title">
  <div class="wrap">
    <div class="section-head">
      <div>
        <p class="eyebrow">The clinic</p>
        <h2 class="h2" id="clinic-title">Visit us in Oshiwara, Andheri West</h2>
      </div>
      <p class="muted">{{ $c['address']['line1'] }}, {{ $c['address']['line2'] }}, {{ $c['address']['locality'] }}, {{ $c['address']['city'] }} {{ $c['address']['postcode'] }}</p>
    </div>
    <div class="photo-row">
      @foreach($c['clinic_photos'] as $p)
        <figure>{!! \App\Support\Img::tag($p['image'], $p['alt'], '(min-width: 900px) 33vw, 90vw', ['max' => 800]) !!}</figure>
      @endforeach
    </div>
  </div>
</section>

<section class="section treatments-overview" aria-labelledby="areas-title">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">What we treat</p>
      <h2 class="h2" id="areas-title">Treatment areas</h2>
    </div>
    <div class="group-grid">
      @foreach($groups as $g)
        <a href="{{ $g['url'] }}" class="group-card">
          <span class="group-card-name">{{ $g['name'] }}</span>
          <span class="group-card-count">{{ $g['services']->count() }} treatments</span>
        </a>
      @endforeach
    </div>
  </div>
</section>

@include('site.parts.reviews')
@include('site.parts.book-section')
@endsection
