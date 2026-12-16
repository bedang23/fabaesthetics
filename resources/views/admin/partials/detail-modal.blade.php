{{-- Enquiry popup: details + status / notes / spam / delete. Opened by any .fab-view-btn (data-* attributes). --}}
@php use App\Support\Leads; @endphp
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#671b32;color:#fff;">
        <h5 class="modal-title" id="detailModalLabel"><i class="fas fa-envelope-open-text mr-2"></i>Enquiry from <span id="dm-title">—</span></h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="text-shadow:none;opacity:.9;"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="fab-quick mb-3" id="dm-quick">
          <a id="dm-call" class="btn btn-sm btn-outline-secondary" href="#"><i class="fas fa-phone mr-1"></i>Call</a>
          <a id="dm-wa" class="btn btn-sm btn-outline-success" href="#" target="_blank" rel="noopener"><i class="fab fa-whatsapp mr-1"></i>WhatsApp</a>
          <a id="dm-mail" class="btn btn-sm btn-outline-secondary" href="#"><i class="fas fa-envelope mr-1"></i>Email</a>
        </div>
        <dl class="row mb-0">
          <dt class="col-sm-3 text-muted">Received</dt> <dd class="col-sm-9" id="dm-date">—</dd>
          <dt class="col-sm-3 text-muted">Name</dt>     <dd class="col-sm-9" id="dm-name">—</dd>
          <dt class="col-sm-3 text-muted">Phone</dt>    <dd class="col-sm-9"><a id="dm-phone" href="#">—</a></dd>
          <dt class="col-sm-3 text-muted">Email</dt>    <dd class="col-sm-9"><a id="dm-email" href="#">—</a></dd>
          <dt class="col-sm-3 text-muted">Treatment</dt> <dd class="col-sm-9" id="dm-treatment">—</dd>
          <dt class="col-sm-3 text-muted">Message</dt>  <dd class="col-sm-9" id="dm-message" style="white-space:pre-wrap;word-break:break-word;">—</dd>
          <dt class="col-sm-3 text-muted">Came from</dt> <dd class="col-sm-9 fab-cell-muted" id="dm-source" style="word-break:break-all;">—</dd>
        </dl>

        <div id="dm-manage" class="fab-manage">
          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="dm-status">Status</label>
              <select id="dm-status" class="form-control">
                <option value="" disabled>Not set</option>
                @foreach(Leads::STATUSES as $key => $s)<option value="{{ $key }}">{{ $s['label'] }}</option>@endforeach
              </select>
            </div>
            <div class="form-group col-md-8">
              <label for="dm-notes">Notes <span class="fab-cell-muted">(only visible here)</span></label>
              <textarea id="dm-notes" class="form-control" rows="2" maxlength="5000" placeholder="e.g. Called on 12 Dec, booked consultation for Saturday"></textarea>
            </div>
          </div>
          <p class="fab-save-msg" id="dm-msg" role="status" aria-live="polite"></p>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <span id="dm-danger">
          <button type="button" class="btn btn-sm btn-outline-warning" id="dm-spam"><i class="fas fa-ban mr-1"></i>Mark as spam</button>
          <button type="button" class="btn btn-sm btn-outline-danger" id="dm-delete"><i class="fas fa-trash mr-1"></i>Delete</button>
        </span>
        <span>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="dm-save"><i class="fas fa-save mr-1"></i>Save</button>
        </span>
      </div>
    </div>
  </div>
</div>

<script>
  // This partial renders inside the page content, before the layout loads jQuery at the bottom,
  // so wait for DOMContentLoaded (fires after those scripts have run) before binding.
  document.addEventListener('DOMContentLoaded', function () {
    var btn = null; // the eye button that opened the popup
    var token = document.querySelector('meta[name="csrf-token"]').content;
    var base = @json(url('/admin/leads'));
    // attr(), not data(): data() turns phone numbers into Numbers and parses JSON-looking text
    function v(k) { return $.trim(btn.attr('data-' + k) || ''); }

    $('#detailModal').on('show.bs.modal', function (event) {
      btn = $(event.relatedTarget);
      var name = v('name'), em = v('email'), ph = v('phone'), digits = ph.replace(/[^\d+]/g, '');
      $('#dm-title').text(name || '—');
      $('#dm-name').text(name || '—');
      $('#dm-email').text(em || '—').attr('href', em ? 'mailto:' + em : '#');
      $('#dm-phone').text(ph || '—').attr('href', digits ? 'tel:' + digits : '#');
      $('#dm-date').text(v('date') || '—');
      $('#dm-message').text(v('message') || '—');
      $('#dm-treatment').text(v('treatment') || '—');
      $('#dm-source').text(v('source') || '—');
      // quick actions (WhatsApp needs a country code: assume India for 10-digit numbers)
      var wa = digits.replace(/^\+/, ''); if (/^0?\d{10}$/.test(wa)) wa = '91' + wa.replace(/^0/, '');
      $('#dm-call').attr('href', 'tel:' + digits).toggle(!!digits);
      $('#dm-wa').attr('href', 'https://wa.me/' + wa).toggle(!!digits);
      $('#dm-mail').attr('href', 'mailto:' + em).toggle(!!em);
      // status / notes (only when this enquiry can be managed)
      var canManage = !!v('id') && !!v('lead-source');
      $('#dm-manage, #dm-save, #dm-danger').toggle(canManage);
      $('#dm-status').val(v('status') || '');
      $('#dm-notes').val(btn.attr('data-notes') || '');
      $('#dm-msg').text('').removeClass('is-error');
    });

    function send(url, body) {
      return fetch(url, { method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify(body || {}) })
        .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.message || 'Could not save'); return j; }); });
    }
    function msg(text, isError) { $('#dm-msg').text(text).toggleClass('is-error', !!isError); }

    function save(status) {
      var body = { notes: $('#dm-notes').val() };
      var s = status || $('#dm-status').val(); if (s) body.status = s;
      msg('Saving…');
      send(base + '/' + v('lead-source') + '/' + v('id'), body).then(function (j) {
        btn.attr('data-status', j.status || '').attr('data-notes', body.notes);
        $('#dm-status').val(j.status || '');
        var row = btn.closest('tr');
        row.find('[data-status-badge]').attr('class', 'fab-status ' + j.class).text(j.label);
        row.toggleClass('is-new', j.status === 'new');
        msg('Saved.');
        if (status === 'spam') setTimeout(function () { $('#detailModal').modal('hide'); }, 500);
      }).catch(function (e) { msg(e.message, true); });
    }
    $('#dm-save').on('click', function () { save(); });
    $('#dm-spam').on('click', function () { save('spam'); });
    $('#dm-delete').on('click', function () {
      if (!confirm('Delete this enquiry permanently? This cannot be undone.')) return;
      send(base + '/' + v('lead-source') + '/' + v('id') + '/delete').then(function () {
        var row = btn.closest('tr');
        $('#detailModal').modal('hide');
        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#example1')) { $('#example1').DataTable().row(row).remove().draw(false); }
        else { row.remove(); }
      }).catch(function (e) { msg(e.message, true); });
    });
  });
</script>
