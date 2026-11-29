@extends('admin.template')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>SEO: Redirects</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{url('admin/dashboard')}}">Home</a></li>
            <li class="breadcrumb-item active">SEO: Redirects</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  @if(session()->has('mesg'))
    <div class="alert alert-info m-3">{{ session()->get('mesg') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger m-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <section class="content">
    <div class="container-fluid">
      <div class="callout callout-info">
        When you rename a page or delete a treatment / blog, add a redirect from the old address so Google rankings and old links keep working.
        Redirects only apply to addresses that no longer exist on the site.
      </div>
      <div class="card">
        <div class="card-header"><h3 class="card-title mb-0">Add redirect</h3></div>
        <form method="post" action="{{ url('admin/seo/redirects') }}" class="card-body">
          @csrf
          <div class="form-row">
            <div class="col-md-5 mb-2"><input class="form-control" name="from_path" value="{{ old('from_path') }}" placeholder="Old path, e.g. /services/skin-treatment/old-name" required></div>
            <div class="col-md-5 mb-2"><input class="form-control" name="to_path" value="{{ old('to_path') }}" placeholder="New path or full URL, e.g. /services/skin-treatment/hydrafacial" required></div>
            <div class="col-md-1 mb-2">
              <select name="status_code" class="form-control"><option value="301">301</option><option value="302">302</option></select>
            </div>
            <div class="col-md-1 mb-2"><button class="btn btn-primary btn-block">Add</button></div>
          </div>
        </form>
      </div>

      <div class="card">
        <div class="card-body table-responsive p-0">
          <table class="table table-hover mb-0">
            <thead><tr><th>From</th><th>To</th><th>Type</th><th>Hits</th><th></th></tr></thead>
            <tbody>
              @forelse($redirects as $r)
                <tr>
                  <td><code>{{ $r->from_path }}</code></td>
                  <td><a href="{{ url($r->to_path) }}" target="_blank">{{ $r->to_path }}</a></td>
                  <td>{{ $r->status_code }}</td>
                  <td>{{ $r->hits }}</td>
                  <td class="text-right">
                    <form method="post" action="{{ url('admin/seo/redirects/' . $r->id . '/delete') }}" onsubmit="return confirm('Remove this redirect?')">
                      @csrf <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No redirects yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
