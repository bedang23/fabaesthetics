@extends('admin.template')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 text-center">
              @if($mesg ?? '')
              <div class="alert alert-danger">
                  {{ $mesg }}
              </div>
              @endif
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      @foreach($stats as $st)
        <div class="col-sm-6 col-xl-3">
          <a href="{{ $st['url'] }}" class="fab-stat card">
            <span class="fab-stat-ico"><i class="fas {{ $st['icon'] }}"></i></span>
            <span class="fab-stat-body">
              <span class="fab-stat-value">{{ number_format($st['value']) }}</span>
              <span class="fab-stat-label">{{ $st['label'] }}</span>
              <span class="fab-stat-sub">{{ $st['sub'] }}</span>
            </span>
          </a>
        </div>
      @endforeach
    </div>

    <div class="card">
      <div class="card-header fab-leads-header">
        <h3 class="card-title mb-0"><i class="fas fa-inbox mr-2"></i>Latest enquiries</h3>
        <span>
          <a href="{{ url('admin/contact') }}" class="btn btn-sm btn-outline-secondary">All contact enquiries</a>
          <a href="{{ url('admin/enquiryform') }}" class="btn btn-sm btn-outline-secondary">All landing page enquiries</a>
        </span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 fab-leads">
            <thead><tr><th>Received</th><th>From</th><th>Name</th><th class="d-none d-md-table-cell">Phone / Email</th><th class="d-none d-lg-table-cell">Message</th><th class="text-center">View</th></tr></thead>
            <tbody>
            @forelse($latest as $r)
              @php $at = $r->created_at ? \Carbon\Carbon::parse($r->created_at) : null; @endphp
              <tr>
                <td>@if($at)<div class="fab-date">{{ $at->format('d M Y') }}</div><div class="fab-cell-muted">{{ $at->format('g:i A') }}</div>@else<span class="fab-cell-muted">Not recorded</span>@endif</td>
                <td><span class="fab-badge">{{ $r->kind }}</span></td>
                <td class="fab-lead-name">{{ $r->name }}</td>
                <td class="d-none d-md-table-cell fab-contact">@if($r->phone)<div>{{ $r->phone }}</div>@endif<div class="fab-cell-muted fab-wrap">{{ $r->email }}</div></td>
                <td class="d-none d-lg-table-cell"><div class="fab-msg-preview">{{ $r->message }}</div></td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm btn-primary fab-view-btn" title="View full enquiry" data-toggle="modal" data-target="#detailModal"
                    data-name="{{ $r->name }}" data-email="{{ $r->email }}" data-phone="{{ $r->phone }}"
                    data-date="{{ $at ? $at->format('d M Y, g:i A') : 'Not recorded' }}" data-message="{{ $r->message }}"
                    data-treatment="{{ $r->treatment ?? '' }}"
                    data-source="{{ collect([$r->utm_source, $r->utm_medium, $r->utm_campaign])->filter()->implode(' / ') . ($r->page_url ? '  ·  ' . $r->page_url : '') }}">
                    <i class="fas fa-eye"></i>
                  </button>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center fab-cell-muted py-4">No enquiries yet.</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</div>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

@include('admin.partials.detail-modal')

@endsection


