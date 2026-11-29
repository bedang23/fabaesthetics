@if(count($seo->breadcrumbs) > 1)
<nav class="breadcrumbs" aria-label="Breadcrumb">
  <ol>
    @foreach($seo->breadcrumbs as $i => $c)
      <li>
        @if(!empty($c[1]) && $i < count($seo->breadcrumbs) - 1)
          <a href="{{ $c[1] }}">{{ $c[0] }}</a>
        @else
          <span aria-current="page">{{ $c[0] }}</span>
        @endif
      </li>
    @endforeach
  </ol>
</nav>
@endif
