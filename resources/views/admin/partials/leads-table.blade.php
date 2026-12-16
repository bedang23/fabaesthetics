{{-- Shared enquiry table. Expects $rows (newest first), $source ('contacts' | 'forms'), $hasStatus, optional $ranges (id => 'After 17 Feb 2025').
     Responsive: checkbox / Received / Name & contact / View always show; the "+" opens the rest on small screens. --}}
@php
  use App\Support\Leads;
  // Rows saved by the old website (Feb 2025 onwards) have no date: say so instead of showing a dash
  $noDate = 'Not recorded';
  $noDateTitle = 'Saved by the previous website, which did not record the date';
@endphp
<table id="example1" class="table table-hover table-bordered fab-leads" style="width:100%">
  <thead>
    <tr>
      <th class="no-sort all fab-check-col"><input type="checkbox" id="checkAll" aria-label="Select all on this page"></th>
      <th class="all" style="width:115px;">Received</th>
      <th class="all" style="width:210px;">Name<span class="d-none d-sm-inline"> &amp; contact</span></th>
      @if($hasStatus)<th class="min-tablet-p" style="width:115px;">Status</th>@endif
      <th class="min-tablet-l">Message</th>
      <th class="no-sort text-center all" style="width:60px;">View</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $r)
      @php
        $at = !empty($r->created_at) ? \Carbon\Carbon::parse($r->created_at) : null;
        $status = $hasStatus ? ($r->status ?? null) : null;
        $src = collect([$r->utm_source ?? null, $r->utm_medium ?? null, $r->utm_campaign ?? null])->filter()->implode(' / ')
             . (!empty($r->page_url) ? '  ·  ' . $r->page_url : '');
      @endphp
      <tr class="{{ $status === 'new' ? 'is-new' : '' }}" data-row="{{ $r->id }}">
        <td class="fab-check-col"><input type="checkbox" class="lead-check" value="{{ $r->id }}" aria-label="Select enquiry from {{ $r->name }}"></td>
        {{-- undated rows sort by id, below every dated row --}}
        <td data-order="{{ $at ? $at->timestamp : $r->id }}">
          @if($at)
            <div class="fab-date">{{ $at->format('d M Y') }}</div>
            <div class="fab-cell-muted">{{ $at->format('g:i A') }}</div>
          @else
            <span class="fab-nodate" title="{{ $noDateTitle }}">{{ $noDate }}</span>
            @if(!empty($ranges[$r->id]))<div class="fab-cell-muted fab-range">{{ $ranges[$r->id] }}</div>@endif
          @endif
        </td>
        <td>
          <div class="fab-lead-name">{{ $r->name }}</div>
          @if($r->phone)<div class="fab-lead-line"><a href="tel:{{ preg_replace('/[^\d+]/', '', $r->phone) }}">{{ $r->phone }}</a></div>@endif
          @if($r->email)<div class="fab-cell-muted fab-wrap fab-lead-line">{{ $r->email }}</div>@endif
        </td>
        @if($hasStatus)
          <td data-order="{{ $status ?? 'zz' }}"><span class="fab-status {{ Leads::badgeClass($status) }}" data-status-badge>{{ Leads::label($status) }}</span>
            @if(!empty($r->notes))<i class="fas fa-sticky-note fab-note-ico" title="Has notes"></i>@endif
          </td>
        @endif
        <td>
          @if(!empty($r->treatment))<span class="fab-badge mb-1">{{ $r->treatment }}</span>@endif
          <div class="fab-msg-preview">{{ $r->message }}</div>
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-sm btn-primary fab-view-btn" title="Open enquiry"
            data-toggle="modal" data-target="#detailModal"
            data-id="{{ $r->id }}" data-lead-source="{{ $source }}"
            data-status="{{ $status }}" data-notes="{{ $hasStatus ? ($r->notes ?? '') : '' }}"
            data-name="{{ $r->name }}"
            data-email="{{ $r->email }}"
            data-phone="{{ $r->phone }}"
            data-date="{{ $at ? $at->format('d M Y, g:i A') : $noDate . (!empty($ranges[$r->id]) ? ' · ' . lcfirst($ranges[$r->id]) : '') . ' (' . strtolower($noDateTitle) . ')' }}"
            data-message="{{ $r->message }}"
            data-treatment="{{ $r->treatment ?? '' }}"
            data-source="{{ $src }}">
            <i class="fas fa-eye"></i>
          </button>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
