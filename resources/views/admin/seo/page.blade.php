@extends('admin.template')

@section('content')
@php
  [$defTitle, $defDesc] = $defaults;
  $v = fn ($f) => old($f, $row->{$f} ?? '');
  $pageUrl = url($page['path']);
@endphp
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-7"><h1>SEO: {{ $page['label'] }}</h1></div>
        <div class="col-sm-5">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ url('admin/seo') }}">SEO</a></li>
            <li class="breadcrumb-item active">{{ $page['label'] }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  @if(session()->has('mesg'))<div class="alert alert-success mx-3">{{ session('mesg') }}</div>@endif
  @if($errors->any())
    <div class="alert alert-danger mx-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <section class="content">
    <div class="container-fluid">
      <form method="post" action="{{ url('admin/seo/pages/' . $key) }}" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-header d-flex align-items-center">
                <h3 class="card-title mb-0"><i class="fas fa-search mr-1"></i> Google listing</h3>
                <a href="{{ $pageUrl }}" target="_blank" rel="noopener" class="ml-auto small">{{ $page['path'] }} <i class="fas fa-external-link-alt"></i></a>
              </div>
              <div class="card-body">
                <div class="seo-preview mb-4" aria-hidden="true">
                  <div class="seo-preview-url">{{ $pageUrl }}</div>
                  <div class="seo-preview-title" id="seoPrevTitle"></div>
                  <div class="seo-preview-desc" id="seoPrevDesc"></div>
                </div>
                <div class="form-group">
                  <label for="seo_title">SEO Title <small class="text-muted" data-count-for="seo_title" data-max="60"></small></label>
                  <input type="text" name="title" id="seo_title" value="{{ $v('title') }}" class="form-control" maxlength="120" placeholder="{{ $defTitle }}" data-default="{{ $defTitle }}">
                  <small class="form-text-help">Aim for 50–60 characters, main keyword first. Leave empty to use the built-in title shown in grey.</small>
                </div>
                <div class="form-group">
                  <label for="seo_description">Meta Description <small class="text-muted" data-count-for="seo_description" data-max="160"></small></label>
                  <textarea name="description" id="seo_description" rows="3" class="form-control" maxlength="320" placeholder="{{ $defDesc }}" data-default="{{ $defDesc }}">{{ $v('description') }}</textarea>
                  <small class="form-text-help">120–160 characters with a clear call to action.</small>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="focus_keyword">Focus Keyword</label>
                    <input type="text" name="focus_keyword" id="focus_keyword" value="{{ $v('focus_keyword') }}" class="form-control" placeholder="e.g. skin clinic in andheri west">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="canonical_url">Canonical URL <small class="text-muted">(optional)</small></label>
                    <input type="url" name="canonical_url" id="canonical_url" value="{{ $v('canonical_url') }}" class="form-control" placeholder="{{ $pageUrl }}">
                  </div>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-image mr-1"></i> Social share image</h3></div>
              <div class="card-body">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    @if(!empty($row->og_image))
                      <img src="{{ asset($row->og_image) }}" alt="" class="d-block mb-2" style="max-width:100%;max-height:140px;border-radius:6px">
                      <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="og_image_remove" name="og_image_remove" value="1">
                        <label class="custom-control-label" for="og_image_remove">Remove this image</label>
                      </div>
                    @endif
                    <input type="file" name="og_image" class="form-control-file" accept="image/jpeg,image/png,image/webp">
                    <small class="form-text-help d-block">1200×630 px, JPG/PNG/WebP, max 4 MB. Used on WhatsApp, Facebook, LinkedIn and as the page's main image for Google. Leave empty for the default.</small>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="og_image_alt">Image description (alt text)</label>
                    <input type="text" name="og_image_alt" id="og_image_alt" value="{{ $v('og_image_alt') }}" class="form-control" placeholder="e.g. Reception at Fab Aesthetics clinic, Andheri West">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card">
              <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-eye mr-1"></i> Indexing</h3></div>
              <div class="card-body">
                @include('admin.partials.index-switches', [
                  'noindex' => !$indexed,
                  'done' => !empty($row->seo_reviewed_at),
                  'doneAt' => $row->seo_reviewed_at ?? null,
                  'isNew' => false,
                ])
                @if(!$page['index'] && !isset($row->noindex))
                  <small class="d-block mt-2 text-muted">This page is new with the redesign, so it starts hidden.</small>
                @endif
              </div>
              <div class="card-footer d-flex">
                <a href="{{ url('admin/seo') }}" class="btn btn-default">Back</a>
                <button class="btn btn-primary ml-auto"><i class="fas fa-save"></i> Save</button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>

<script>
  (function () {
    function bind(id, out) {
      var el = document.getElementById(id), target = document.getElementById(out);
      var counter = document.querySelector('[data-count-for="' + id + '"]'), max = +counter.dataset.max;
      function update() {
        var val = el.value.trim(), shown = val || el.dataset.default;
        target.textContent = shown;
        counter.textContent = '(' + shown.length + '/' + max + (val ? '' : ', default') + ')';
        counter.style.color = shown.length > max ? '#c0392b' : (shown.length >= max * 0.7 ? '#1e8449' : '');
      }
      el.addEventListener('input', update); update();
    }
    bind('seo_title', 'seoPrevTitle');
    bind('seo_description', 'seoPrevDesc');
  })();
</script>
<style>
  .seo-preview { border: 1px solid #e3e3e3; border-radius: 8px; padding: 12px 14px; background: #fff; font-family: Arial, sans-serif; max-width: 640px; }
  .seo-preview-url { color: #1a7f37; font-size: 12px; }
  .seo-preview-title { color: #1a0dab; font-size: 19px; line-height: 1.3; margin: 3px 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .seo-preview-desc { color: #4d5156; font-size: 13px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>
@endsection
