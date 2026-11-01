{{-- Month-wise Excel download. Expects $source ('contacts' | 'forms') and $months (['2026-10' => 'October 2026']) --}}
<form method="get" action="{{ url('/admin/leads/export') }}" class="form-inline float-right fab-export-form">
  <input type="hidden" name="source" value="{{ $source }}">
  <select name="month" class="form-control form-control-sm mr-2" aria-label="Month to download">
    @foreach ($months as $value => $label)
      <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
    <option value="all">All time</option>
  </select>
  <button type="submit" class="btn btn-sm btn-success">
    <i class="fas fa-file-excel mr-1"></i>Download Excel
  </button>
</form>
