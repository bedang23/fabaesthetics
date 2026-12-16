{{-- Shared enquiry table (Contact + Landing Page). Expects $rows (DB rows, newest first).
     Responsive columns: Received / Name / View always show; the "+" in the Received cell reveals the rest on small screens. --}}
@php
  // Rows saved by the old website (Feb 2025 onwards) have no date: show that honestly instead of a dash
  $noDate = 'Not recorded';
  $noDateTitle = 'Saved by the previous website, which did not record the date';
@endphp
<table id="example1" class="table table-hover table-bordered fab-leads" style="width:100%">
  <thead>
    <tr>
      <th class="all" style="width:120px;">Received</th>
      <th class="all" style="width:170px;">Name</th>
      <th class="min-tablet-p" style="width:220px;">Phone / Email</th>
      <th class="desktop">Message</th>
      <th class="no-sort text-center all" style="width:64px;">View</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $r)
      @php
        $at = !empty($r->created_at) ? \Carbon\Carbon::parse($r->created_at) : null;
        $source = collect([$r->utm_source ?? null, $r->utm_medium ?? null, $r->utm_campaign ?? null])->filter()->implode(' / ')
                . (!empty($r->page_url) ? '  ·  ' . $r->page_url : '');
      @endphp
      <tr>
        {{-- undated rows sort by id, below every dated row --}}
        <td data-order="{{ $at ? $at->timestamp : $r->id }}">
          @if($at)
            <div class="fab-date">{{ $at->format('d M Y') }}</div>
            <div class="fab-cell-muted">{{ $at->format('g:i A') }}</div>
          @else
            <span class="fab-cell-muted" title="{{ $noDateTitle }}">{{ $noDate }}</span>
          @endif
        </td>
        <td class="fab-lead-name">{{ $r->name }}</td>
        <td>
          @if($r->phone)<div><a href="tel:{{ preg_replace('/[^\d+]/', '', $r->phone) }}">{{ $r->phone }}</a></div>@endif
          @if($r->email)<div class="fab-cell-muted fab-wrap">{{ $r->email }}</div>@endif
        </td>
        <td>
          @if(!empty($r->treatment))<span class="fab-badge mb-1">{{ $r->treatment }}</span>@endif
          <div class="fab-msg-preview">{{ $r->message }}</div>
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-sm btn-primary fab-view-btn" title="View full enquiry"
            data-toggle="modal" data-target="#detailModal"
            data-name="{{ $r->name }}"
            data-email="{{ $r->email }}"
            data-phone="{{ $r->phone }}"
            data-date="{{ $at ? $at->format('d M Y, g:i A') : $noDate . ' (' . strtolower($noDateTitle) . ')' }}"
            data-message="{{ $r->message }}"
            data-treatment="{{ $r->treatment ?? '' }}"
            data-source="{{ $source }}">
            <i class="fas fa-eye"></i>
          </button>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
