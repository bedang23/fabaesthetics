@extends('layouts.site')
@section('body_class', 'page-blogs')

@section('content')
@include('site.parts.page-header', [
  'eyebrow' => 'Fab Aesthetics journal',
  'title' => $category ? $label . ' Articles' : 'Skincare Tips, Treatment Guides & Expert Advice',
  'lead' => $category
      ? 'Dermatologist-written guides on ' . strtolower($label) . ' from Dr. Samreen Khan and the Fab Aesthetics team.'
      : 'Expert skincare tips, treatment guides and the latest in aesthetic care from Dr. Samreen Khan.',
])

<section class="section">
  <div class="wrap">
    <nav class="filter-chips" aria-label="Blog categories">
      <a href="{{ route('blog.list') }}" @if(!$category) aria-current="page" @endif>All <span>{{ $categories->sum() }}</span></a>
      @foreach($categories as $cat => $count)
        <a href="{{ route('blog.category', $cat) }}" @if($category === $cat) aria-current="page" @endif>{{ \App\Support\Catalog::categoryLabel($cat) }} <span>{{ $count }}</span></a>
      @endforeach
    </nav>

    @php $list = $blogs->getCollection(); $first = $blogs->currentPage() === 1 ? $list->first() : null; @endphp
    @if($first)
      @include('site.parts.blog-card', ['b' => $first, 'large' => true, 'heading' => 'h2'])
    @endif
    <div class="card-grid card-grid--3">
      @foreach($first ? $list->slice(1) : $list as $b)
        @include('site.parts.blog-card', ['b' => $b, 'heading' => 'h2'])
      @endforeach
    </div>

    {{ $blogs->onEachSide(1)->links() }}
  </div>
</section>

@include('site.parts.book-section')
@endsection
