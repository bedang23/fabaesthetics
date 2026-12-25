@extends('admin.template')
@php $editing = $row->exists; @endphp

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>{{ $editing ? 'Edit ' . $row->name : 'Add celebrity' }}</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/admin/celebrities') }}">Celebrities</a></li>
            <li class="breadcrumb-item active">{{ $editing ? 'Edit' : 'Add' }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-8">
          <div class="card">
            <form method="post" enctype="multipart/form-data" action="{{ $editing ? url('admin/celebrities/' . $row->id) : url('admin/celebrities') }}">
              @csrf
              <div class="card-body">
                <div class="form-group">
                  <label for="name">Name</label>
                  <input type="text" id="name" name="name" maxlength="120" required class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $row->name) }}" placeholder="e.g. Sonam Arora">
                  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  <small class="form-text-help">Shown under the photo, and used in the photo’s description for Google: “{name} with Dr. Samreen Khan at Fab Aesthetics”.</small>
                </div>

                <div class="form-group">
                  <label for="image">Photo {{ $editing ? '(leave empty to keep the current one)' : '' }}</label>
                  @if($editing)
                    <div class="mb-2"><img src="{{ asset($row->image) }}" alt="" id="imgCurrent" class="fab-celeb-preview"></div>
                  @endif
                  <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control-file @error('image') is-invalid @enderror" {{ $editing ? '' : 'required' }}>
                  @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                  <img id="imgPreview" alt="" class="fab-celeb-preview mt-2" hidden>
                  <small class="form-text-help">JPG, PNG or WebP, up to 10 MB. Any shape works — portrait or landscape — the whole photo is shown. Large photos are resized automatically.</small>
                </div>

                <div class="form-row">
                  <div class="form-group col-sm-4">
                    <label for="sort_order">Order</label>
                    <input type="number" id="sort_order" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $row->sort_order) }}">
                    <small class="form-text-help">Lower numbers show first.</small>
                  </div>
                  <div class="form-group col-sm-8 d-flex align-items-center">
                    <div class="custom-control custom-switch mt-3">
                      <input type="checkbox" class="custom-control-input" id="is_visible" name="is_visible" value="1" {{ old('is_visible', $row->is_visible) ? 'checked' : '' }}>
                      <label class="custom-control-label" for="is_visible">Show on the home page</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer d-flex justify-content-between">
                <a href="{{ url('admin/celebrities') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>{{ $editing ? 'Save' : 'Add to home page' }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('image'), prev = document.getElementById('imgPreview');
    input.addEventListener('change', function () {
      var f = input.files && input.files[0];
      if (!f) { prev.hidden = true; return; }
      prev.src = URL.createObjectURL(f); prev.hidden = false;
      var cur = document.getElementById('imgCurrent'); if (cur) cur.style.opacity = .35;
    });
  });
</script>
@endsection
