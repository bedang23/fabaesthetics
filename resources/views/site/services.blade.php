@extends('layouts.site')
@section('body_class', 'page-services')

@php $menu = config('menu'); @endphp

@section('content')
@include('site.parts.page-header', [
  'eyebrow' => 'Our services',
  'title' => 'Skin tightening, face lift & beyond',
  'lead' => 'A curated menu of medical-grade aesthetic treatments in Andheri West, Mumbai — personally selected, combined and prescribed by Dr. Samreen Khan. Not sure what you need? Book a consultation and we will plan it with you.',
])

<section class="section services services--page" id="menu" aria-label="All treatments">
  <div class="wrap">
    <div class="sig-strip">
      <p class="eyebrow">Signature</p>
      <ul>
        @foreach($menu['signature'] as $t)
          @php $svc = \App\Support\Catalog::findBySlug($t['slug']); @endphp
          <li><a href="{{ $svc ? $svc->url : '#book' }}">{{ $t['name'] }} <svg class="i"><use href="#i-arrow"/></svg></a></li>
        @endforeach
      </ul>
    </div>
    @include('site.parts.menu-grid', ['h' => 'h2'])
  </div>
</section>

@include('site.parts.book-section')
@endsection
