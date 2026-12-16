{{-- Excel download, all time or one month. Expects $source ('contacts' | 'forms') and $months (['2026-10' => 'October 2026']) --}}
<form method="get" action="{{ url('/admin/leads/export') }}" class="fab-export-form">
  <input type="hidden" name="source" value="{{ $source }}">
  <label class="fab-export-label mb-0" for="export-month-{{ $source }}">Download</label>
  <select name="month" id="export-month-{{ $source }}" class="form-control form-control-sm" aria-label="Which enquiries to download">
    <option value="all">All enquiries</option>
    @foreach ($months as $value => $label)
      <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
  </select>
  <button type="submit" class="btn btn-sm btn-success">
    <i class="fas fa-file-excel mr-1"></i>Excel
  </button>
</form>
