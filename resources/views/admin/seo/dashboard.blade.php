@extends('admin.template')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1>SEO Dashboard</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">SEO</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  @if(session()->has('mesg'))<div class="alert alert-success mx-3">{{ session('mesg') }}</div>@endif
  @if(session()->has('error'))<div class="alert alert-danger mx-3">{{ session('error') }}</div>@endif

  <section class="content">
    <div class="container-fluid">

      {{-- Site-wide switch --}}
      <div class="card site-switch {{ $siteHidden ? 'is-hidden' : '' }}">
        <div class="card-body d-md-flex align-items-center justify-content-between">
          <div class="mb-3 mb-md-0 pr-md-4">
            <h5 class="mb-1">
              @if($siteHidden)
                <i class="fas fa-eye-slash text-danger"></i> The whole website is hidden from Google
              @else
                <i class="fas fa-globe text-success"></i> Website visible to Google
              @endif
            </h5>
            <div class="text-muted small">
              @if($siteHidden)
                Every page sends <code>noindex</code> and the sitemap is empty, whatever the switches below say. Google will start dropping pages within days.
              @else
                Each page follows its own <strong>Show in Google</strong> switch below. Use the site-wide switch only for emergencies or a staging copy.
              @endif
              @if($siteChanged)<br>Last changed {{ $siteChanged }}.@endif
            </div>
          </div>
          <form method="post" action="{{ url('admin/seo/site-index') }}" class="form-inline flex-nowrap"
                @if($siteHidden) onsubmit="return confirm('Make the website visible to Google again?')" @endif>
            @csrf
            @if($siteHidden)
              <input type="hidden" name="hide" value="0">
              <button class="btn btn-success"><i class="fas fa-eye"></i> Show website in Google</button>
            @else
              <input type="hidden" name="hide" value="1">
              <input type="text" name="confirm" class="form-control form-control-sm mr-2" placeholder="Type HIDE" style="width:110px" autocomplete="off" required>
              <button class="btn btn-outline-danger btn-sm"><i class="fas fa-eye-slash"></i> Hide whole website</button>
            @endif
          </form>
        </div>
      </div>

      {{-- Summary --}}
      <div class="row">
        @foreach([['Pages', $stats['total'], 'fa-file-alt', 'all'], ['Shown in Google', $stats['indexed'], 'fa-check-circle', 'indexed'], ['Hidden', $stats['hidden'], 'fa-eye-slash', 'hidden'], ['SEO done', $stats['done'], 'fa-flag-checkered', 'done'], ['Need attention', $stats['issues'], 'fa-exclamation-triangle', 'issues']] as [$label, $n, $icon, $filter])
          <div class="col-6 col-md">
            <button type="button" class="stat-tile" data-status="{{ $filter }}">
              <i class="fas {{ $icon }}"></i><strong>{{ $n }}</strong><span>{{ $label }}</span>
            </button>
          </div>
        @endforeach
      </div>

      <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
          <div class="btn-group btn-group-sm flex-wrap mr-3 mb-2 mb-md-0" role="group" aria-label="Section">
            <button type="button" class="btn btn-outline-secondary active" data-section="">All</button>
            @foreach($sections as $s)
              <button type="button" class="btn btn-outline-secondary" data-section="{{ $s }}">{{ $s }}</button>
            @endforeach
          </div>
          <input type="search" class="form-control form-control-sm ml-md-auto" style="max-width:240px" placeholder="Search pages…" data-search>
        </div>
        <div class="card-body p-0 table-responsive">
          <table class="table table-hover mb-0 seo-table">
            <thead>
              <tr>
                <th style="width:110px">Show in Google</th>
                <th>Page</th>
                <th>Google title</th>
                <th>Focus keyword</th>
                <th>Checks</th>
                <th style="width:110px">SEO done</th>
                <th class="text-right" style="width:80px"></th>
              </tr>
            </thead>
            <tbody>
              @foreach($rows as $r)
                <tr data-row data-section="{{ $r['section'] }}" data-indexed="{{ $r['indexed'] ? 1 : 0 }}" data-done="{{ $r['done'] ? 1 : 0 }}" data-issues="{{ $r['issues'] ? 1 : 0 }}"
                    data-text="{{ strtolower($r['label'] . ' ' . $r['title'] . ' ' . $r['keyword'] . ' ' . $r['url']) }}">
                  <td>
                    <div class="custom-control custom-switch">
                      <input type="checkbox" class="custom-control-input" id="ix-{{ $r['type'] }}-{{ $r['id'] }}" data-toggle-index
                             data-type="{{ $r['type'] }}" data-id="{{ $r['id'] }}" {{ $r['indexed'] ? 'checked' : '' }}>
                      <label class="custom-control-label" for="ix-{{ $r['type'] }}-{{ $r['id'] }}"><span class="sr-only">Show {{ $r['label'] }} in Google</span></label>
                    </div>
                  </td>
                  <td>
                    <div class="fab-cell-title">{{ $r['label'] }}</div>
                    <span class="fab-badge">{{ $r['section'] }}</span>
                    <a href="{{ $r['url'] }}" target="_blank" rel="noopener" class="small text-muted ml-1">{{ parse_url($r['url'], PHP_URL_PATH) ?: '/' }} <i class="fas fa-external-link-alt"></i></a>
                  </td>
                  <td class="seo-title-cell">
                    {{ $r['title'] }}
                    @unless($r['custom'])<span class="badge badge-light border ml-1" title="Built-in default; not written yet">default</span>@endunless
                  </td>
                  <td>{!! $r['keyword'] ? e($r['keyword']) : '<span class="text-muted">—</span>' !!}</td>
                  <td>
                    @forelse($r['issues'] as $issue)
                      <span class="badge {{ str_starts_with($issue, 'Banned') ? 'badge-danger' : 'badge-warning' }} font-weight-normal d-inline-block mb-1">{{ $issue }}</span>
                    @empty
                      <span class="badge badge-success font-weight-normal">OK</span>
                    @endforelse
                  </td>
                  <td>{!! $r['done'] ? '<i class="fas fa-check text-success"></i> ' . \Illuminate\Support\Carbon::parse($r['done'])->format('d M Y') : '<span class="text-muted">—</span>' !!}</td>
                  <td class="text-right"><a href="{{ $r['edit'] }}" class="btn btn-sm btn-primary"><i class="fas fa-pen"></i> Edit</a></td>
                </tr>
              @endforeach
              <tr data-empty hidden><td colspan="7" class="text-center text-muted py-4">No pages match.</td></tr>
            </tbody>
          </table>
        </div>
        <div class="card-footer small text-muted">
          Hidden pages get <code>noindex, follow</code> and are left out of the
          <a href="{{ url('sitemap.xml') }}" target="_blank">sitemap</a>. Visitors and ads can still open them.
          New treatment groups and blog categories start hidden; pages that already existed on the old site start shown, so launch doesn't drop their rankings.
        </div>
      </div>
    </div>
  </section>
</div>

<style>
  .site-switch { border-left: 5px solid #1e8449; }
  .site-switch.is-hidden { border-left-color: #c0392b; background: #fff5f4; }
  .stat-tile { width: 100%; display: flex; flex-direction: column; align-items: flex-start; gap: 2px; margin-bottom: 1rem; padding: 14px 16px;
    background: #fff; border: 1px solid #ecdfe2; border-radius: 10px; text-align: left; cursor: pointer; }
  .stat-tile i { color: var(--fab); } .stat-tile strong { font-size: 1.6rem; line-height: 1.1; color: #33262b; } .stat-tile span { color: #8a7b80; font-size: .85rem; }
  .stat-tile.active { border-color: var(--fab); box-shadow: 0 0 0 2px rgba(103,27,50,.15); }
  .seo-table td { font-size: .9rem; }
  .seo-title-cell { max-width: 340px; }
  .seo-table tr[data-indexed="0"] td:not(:first-child):not(:last-child) { opacity: .72; }
  .btn-group .btn.active { background: var(--fab); border-color: var(--fab); color: #fff; }
</style>
<script>
  (function () {
    var token = '{{ csrf_token() }}';
    var state = { section: '', status: 'all', q: '' };
    var rows = [].slice.call(document.querySelectorAll('[data-row]'));

    function apply() {
      var shown = 0;
      rows.forEach(function (tr) {
        var ok = (!state.section || tr.dataset.section === state.section)
          && (state.status === 'all'
            || (state.status === 'indexed' && tr.dataset.indexed === '1')
            || (state.status === 'hidden' && tr.dataset.indexed === '0')
            || (state.status === 'done' && tr.dataset.done === '1')
            || (state.status === 'issues' && tr.dataset.issues === '1'))
          && (!state.q || tr.dataset.text.indexOf(state.q) !== -1);
        tr.hidden = !ok; if (ok) shown++;
      });
      document.querySelector('[data-empty]').hidden = shown > 0;
    }

    document.querySelectorAll('[data-section]').forEach(function (b) {
      if (b.tagName !== 'BUTTON') return;
      b.addEventListener('click', function () {
        document.querySelectorAll('button[data-section]').forEach(function (x) { x.classList.remove('active'); });
        b.classList.add('active'); state.section = b.dataset.section; apply();
      });
    });
    document.querySelectorAll('[data-status]').forEach(function (b) {
      b.addEventListener('click', function () {
        var on = b.classList.contains('active');
        document.querySelectorAll('[data-status]').forEach(function (x) { x.classList.remove('active'); });
        state.status = on ? 'all' : b.dataset.status;
        if (!on && b.dataset.status !== 'all') b.classList.add('active');
        apply();
      });
    });
    document.querySelector('[data-search]').addEventListener('input', function (e) { state.q = e.target.value.trim().toLowerCase(); apply(); });

    document.querySelectorAll('[data-toggle-index]').forEach(function (cb) {
      cb.addEventListener('change', function () {
        var tr = cb.closest('tr'), want = cb.checked;
        cb.disabled = true;
        fetch('{{ url('admin/seo/toggle') }}', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
          body: JSON.stringify({ type: cb.dataset.type, id: cb.dataset.id, indexed: want ? 1 : 0 })
        }).then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
          .then(function (d) { tr.dataset.indexed = d.indexed ? '1' : '0'; })
          .catch(function () { cb.checked = !want; alert('Could not save. Please refresh the page and log in again.'); })
          .finally(function () { cb.disabled = false; });
      });
    });
  })();
</script>
@endsection
