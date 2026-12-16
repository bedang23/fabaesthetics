@extends('admin.template')
{{-- Contact enquiries and Landing page enquiries. Expects $rows, $counts, $filter, $tabs, $source, $meta, $undated, $months --}}
@php
  use App\Support\Leads;
  $hasStatus = Leads::hasStatus($source);
  $base = url($meta['path']);
@endphp

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>{{ $meta['label'] }}</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">{{ $meta['label'] }}</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      @if(session('msg'))<div class="alert alert-success alert-dismissible fade show">{{ session('msg') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>@endif
      @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

      <div class="card">
        <div class="card-header fab-leads-header">
          <h3 class="card-title mb-0"><i class="fas {{ $source === 'forms' ? 'fa-bullhorn' : 'fa-address-card' }} mr-2"></i>{{ $tabs[$filter] }}
            <span class="badge badge-secondary ml-1">{{ $rows->count() }}</span>
          </h3>
          @include('admin.partials.export-leads')
        </div>

        @if($hasStatus)
        <div class="fab-tabs" role="tablist" aria-label="Filter by status">
          @foreach($tabs as $key => $label)
            <a href="{{ $base }}{{ $key === 'inbox' ? '' : '?status=' . $key }}" class="fab-tab {{ $filter === $key ? 'active' : '' }} {{ $key === 'new' && $counts['new'] ? 'has-new' : '' }}" role="tab" aria-selected="{{ $filter === $key ? 'true' : 'false' }}">
              {{ $label }} <span class="fab-tab-count">{{ number_format($counts[$key] ?? 0) }}</span>
            </a>
          @endforeach
        </div>
        @endif

        <div class="card-body">
          @if($undated && in_array($filter, ['inbox', 'all']))
            <p class="fab-note"><i class="fas fa-info-circle mr-1"></i>{{ $undated }} older {{ $undated === 1 ? 'enquiry was' : 'enquiries were' }} saved by the previous website without a date, so {{ $undated === 1 ? 'it shows' : 'they show' }} “Not recorded” with the closest dates we can be sure of. Every new enquiry is now saved with its date and time automatically.</p>
          @endif

          <form method="post" action="{{ url('/admin/leads/' . $source . '/bulk') }}" id="bulkForm" class="fab-bulk" hidden>
            @csrf
            <span class="fab-bulk-count"><strong id="bulkCount">0</strong> selected</span>
            <select name="action" class="form-control form-control-sm" required aria-label="Action for selected enquiries">
              <option value="">Choose action…</option>
              @if($hasStatus)
                <optgroup label="Mark as">
                  @foreach(Leads::STATUSES as $key => $s)<option value="{{ $key }}">{{ $s['label'] }}</option>@endforeach
                </optgroup>
              @endif
              <option value="delete">Delete permanently</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
            <button type="button" class="btn btn-sm btn-link" id="bulkClear">Clear selection</button>
          </form>

          @include('admin.partials.leads-table', ['rows' => $rows, 'source' => $source, 'hasStatus' => $hasStatus, 'ranges' => $ranges])
        </div>
      </div>
    </div>
  </section>
</div>

@include('admin.partials.detail-modal')

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('bulkForm');
    var table = $.fn.DataTable && $.fn.DataTable.isDataTable('#example1') ? $('#example1').DataTable() : null;
    // checked boxes across every page of the table, not only the visible one
    function checked() { return table ? table.$('.lead-check:checked') : $('.lead-check:checked'); }
    function refresh() {
      var n = checked().length;
      document.getElementById('bulkCount').textContent = n;
      form.hidden = n === 0;
    }
    $(document).on('change', '.lead-check', refresh);
    $('#checkAll').on('change', function () {
      // select / clear the rows on the current page
      var rows = table ? table.rows({ page: 'current' }).nodes() : document;
      $('.lead-check', rows).prop('checked', this.checked);
      refresh();
    });
    $('#bulkClear').on('click', function () { checked().prop('checked', false); $('#checkAll').prop('checked', false); refresh(); });
    form.addEventListener('submit', function (e) {
      var action = form.action.value, n = checked().length;
      if (!action || !n) { e.preventDefault(); return; }
      if (action === 'delete' && !confirm('Delete ' + n + ' enquiries permanently? This cannot be undone.')) { e.preventDefault(); return; }
      $(form).find('input[name="ids[]"]').remove();
      checked().each(function () { $('<input type="hidden" name="ids[]">').val(this.value).appendTo(form); });
    });
  });
</script>
@endsection
