{{-- FAQ repeater for service / blog forms. Expects $record (nullable). Saved as JSON; shown on the page and as FAQ rich results. --}}
@php
  $faqRows = old('faq_q') !== null
      ? collect(old('faq_q'))->map(fn ($q, $i) => ['q' => $q, 'a' => old('faq_a')[$i] ?? ''])->all()
      : ($record->faq_list ?? []);
  if (!$faqRows) $faqRows = [['q' => '', 'a' => '']];
@endphp
<div class="card">
  <div class="card-header d-flex align-items-center">
    <h3 class="card-title mb-0"><i class="fas fa-question-circle mr-1"></i> FAQs</h3>
    <button type="button" class="btn btn-sm btn-outline-primary ml-auto" id="faqAdd"><i class="fas fa-plus"></i> Add question</button>
  </div>
  <div class="card-body">
    <small class="form-text-help d-block mb-3">Real questions patients ask. They appear at the end of the page and can show as expandable answers in Google. If left empty, questions found under a “FAQ” heading in the content are used.</small>
    <div id="faqList">
      @foreach($faqRows as $row)
        <div class="faq-row border rounded p-2 mb-2">
          <div class="d-flex mb-1">
            <input type="text" name="faq_q[]" value="{{ $row['q'] }}" class="form-control form-control-sm" placeholder="Question, e.g. How many sessions will I need?">
            <button type="button" class="btn btn-sm btn-link text-danger faq-del" title="Remove"><i class="fas fa-times"></i></button>
          </div>
          <textarea name="faq_a[]" rows="2" class="form-control form-control-sm" placeholder="Answer">{{ $row['a'] }}</textarea>
        </div>
      @endforeach
    </div>
  </div>
</div>
<script>
  (function () {
    document.addEventListener('DOMContentLoaded', function () {
      var list = document.getElementById('faqList');
      document.getElementById('faqAdd').addEventListener('click', function () {
        var row = list.querySelector('.faq-row').cloneNode(true);
        row.querySelectorAll('input,textarea').forEach(function (el) { el.value = ''; });
        list.appendChild(row);
        row.querySelector('input').focus();
      });
      list.addEventListener('click', function (e) {
        var del = e.target.closest('.faq-del');
        if (!del) return;
        var rows = list.querySelectorAll('.faq-row');
        if (rows.length > 1) del.closest('.faq-row').remove();
        else rows[0].querySelectorAll('input,textarea').forEach(function (el) { el.value = ''; });
      });
    });
  })();
</script>
