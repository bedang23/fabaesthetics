@extends('admin.template')
@php use App\Support\LandingPages; @endphp

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>Landing pages</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Landing pages</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      @if(session('msg'))<div class="alert alert-success alert-dismissible fade show">{{ session('msg') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>@endif

      <p class="fab-note"><i class="fas fa-info-circle mr-1"></i>
        Pillar landing pages for Google Ads. A page stays <strong>OFF</strong> until you switch it on — while off, visitors and Google get “page not found”.
        You can still open it with <em>Preview</em> because you are logged in. Enquiries from these pages appear in
        <a href="{{ url('admin/enquiryform') }}">Landing page enquiries</a>.</p>

      <div class="fab-lp-list">
        @foreach($pages as $p)
          <div class="card fab-lp-card {{ $p['live'] ? 'is-live' : '' }}">
            <div class="card-body">
              <div class="fab-lp-top">
                <div>
                  <span class="fab-status {{ $p['live'] ? 'st-booked' : 'st-closed' }}">{{ $p['live'] ? 'LIVE' : 'OFF' }}</span>
                  <h3 class="fab-lp-title">{{ LandingPages::plain($p['name']) }}</h3>
                  <div class="fab-lp-url"><i class="fas fa-link mr-1"></i>{{ $p['url'] }}</div>
                </div>
                <form method="post" action="{{ url('admin/landing-pages/' . $p['key']) }}" class="fab-lp-switch"
                      onsubmit="return confirm(this.live.value === '1' ? 'Switch this page ON? It will be visible to everyone (and Google, if “Show in Google” is on).' : 'Switch this page OFF? Visitors will get “page not found”. Pause any Google Ads pointing to it first.');">
                  @csrf
                  <input type="hidden" name="live" value="{{ $p['live'] ? '0' : '1' }}">
                  <button type="submit" class="btn {{ $p['live'] ? 'btn-outline-danger' : 'btn-success' }}">
                    <i class="fas {{ $p['live'] ? 'fa-power-off' : 'fa-play' }} mr-1"></i>{{ $p['live'] ? 'Switch off' : 'Switch on' }}
                  </button>
                </form>
              </div>
              <dl class="fab-lp-meta">
                <div><dt>Google title</dt><dd>{{ \App\Support\SeoPages::row($p['key'])->title ?? $p['meta_title'] }}</dd></div>
                <div><dt>Show in Google</dt><dd>
                  @if(!$p['live'])<span class="fab-cell-muted">Not while the page is off</span>
                  @elseif($p['indexable'])<span class="text-success"><i class="fas fa-check mr-1"></i>Yes</span>
                  @else<span class="text-danger"><i class="fas fa-eye-slash mr-1"></i>Hidden (SEO dashboard)</span>@endif
                </dd></div>
                <div><dt>Enquiries from this page</dt><dd>{{ number_format($p['leads']) }}</dd></div>
                @if($p['changed'])<div><dt>Last switched</dt><dd>{{ \App\Support\Leads::at($p['changed'])->format('d M Y, g:i A') }}</dd></div>@endif
              </dl>
              <div class="fab-lp-actions">
                <a href="{{ $p['url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye mr-1"></i>{{ $p['live'] ? 'Open page' : 'Preview' }}</a>
                <a href="{{ url('admin/seo/pages/' . $p['key']) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-search mr-1"></i>SEO settings</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
</div>
@endsection
