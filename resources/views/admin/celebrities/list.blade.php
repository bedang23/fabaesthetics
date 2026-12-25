@extends('admin.template')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>Celebrities</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Celebrities</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      @if(session('msg'))<div class="alert alert-success alert-dismissible fade show">{{ session('msg') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>@endif

      <div class="card">
        <div class="card-header fab-leads-header">
          <h3 class="card-title mb-0"><i class="fas fa-star mr-2"></i>“Trusted by celebrities” on the home page
            <span class="badge badge-secondary ml-1">{{ $rows->where('is_visible', true)->count() }} shown</span>
          </h3>
          <span>
            <a href="{{ url('/') }}#celebs-title" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="fas fa-external-link-alt mr-1"></i>See on website</a>
            <a href="{{ url('admin/celebrities/create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i>Add celebrity</a>
          </span>
        </div>
        <div class="card-body">
          <p class="fab-cell-muted mb-3">Photos are shown whole (never cropped) and open larger when clicked. They appear in the order below — lower numbers first.</p>
          @if($rows->isEmpty())
            <p class="text-center fab-cell-muted py-4">No celebrities yet. Click “Add celebrity” to add the first photo.</p>
          @else
          <div class="fab-celeb-grid">
            @foreach($rows as $r)
              <div class="fab-celeb-card {{ $r->is_visible ? '' : 'is-hidden' }}">
                <div class="fab-celeb-photo"><img src="{{ asset($r->image) }}" alt="{{ $r->name }}" loading="lazy"></div>
                <div class="fab-celeb-body">
                  <div class="d-flex justify-content-between align-items-start">
                    <strong>{{ $r->name }}</strong>
                    <span class="fab-status {{ $r->is_visible ? 'st-booked' : 'st-closed' }}">{{ $r->is_visible ? 'Shown' : 'Hidden' }}</span>
                  </div>
                  <div class="fab-cell-muted small">Order: {{ $r->sort_order }}</div>
                  <div class="fab-celeb-actions">
                    <a href="{{ url('admin/celebrities/' . $r->id . '/edit') }}" class="btn btn-sm btn-primary"><i class="fas fa-edit mr-1"></i>Edit</a>
                    <form method="post" action="{{ url('admin/celebrities/' . $r->id . '/toggle') }}" class="d-inline">@csrf
                      <button type="submit" class="btn btn-sm btn-outline-secondary">{{ $r->is_visible ? 'Hide' : 'Show' }}</button>
                    </form>
                    <form method="post" action="{{ url('admin/celebrities/' . $r->id . '/delete') }}" class="d-inline" onsubmit="return confirm('Remove this photo from the home page? This cannot be undone.');">@csrf
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                    </form>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          @endif
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
