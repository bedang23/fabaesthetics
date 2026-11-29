{{-- "Show in Google" + "SEO done" switches. Expects $noindex (bool), $done (bool), $doneAt (date|null), $isNew (bool). --}}
@php
  $hasOld = session()->hasOldInput();
  $indexed = $hasOld ? (bool) old('indexed') : !$noindex;
  $doneOn = $hasOld ? (bool) old('seo_done') : $done;
  $siteHidden = \App\Support\SiteSettings::siteNoindex();
@endphp
<div class="index-box {{ $indexed ? 'is-on' : 'is-off' }}" data-index-box>
  <div class="custom-control custom-switch">
    <input type="checkbox" class="custom-control-input" id="indexed" name="indexed" value="1" {{ $indexed ? 'checked' : '' }}>
    <label class="custom-control-label" for="indexed"><strong>Show in Google</strong></label>
  </div>
  <small class="mt-1 index-on-text">Google may index this page and it is listed in the sitemap.</small>
  <small class="mt-1 index-off-text">Hidden: <code>noindex</code> tag, left out of the sitemap. Visitors can still open it.</small>
  @if($isNew)<small class="d-block mt-1 text-muted">New pages start hidden. Switch on when the SEO work is done.</small>@endif
  @if($siteHidden)<small class="d-block mt-1 text-danger"><i class="fas fa-exclamation-triangle"></i> The whole site is currently hidden from Google (SEO → Dashboard).</small>@endif
</div>
<div class="custom-control custom-checkbox mt-2">
  <input type="checkbox" class="custom-control-input" id="seo_done" name="seo_done" value="1" {{ $doneOn ? 'checked' : '' }}>
  <label class="custom-control-label" for="seo_done">SEO work done
    @if($doneAt)<small class="text-muted">({{ \Illuminate\Support\Carbon::parse($doneAt)->format('d M Y') }})</small>@endif
  </label>
</div>
<style>
  .index-box { border: 1px solid #e3d6d9; border-left-width: 4px; border-radius: 6px; padding: 10px 12px; background: #fff; }
  .index-box.is-on { border-left-color: #1e8449; }
  .index-box.is-off { border-left-color: #b9770e; background: #fffaf2; }
  .index-on-text, .index-off-text { display: block; }
  .index-box.is-on .index-off-text, .index-box.is-off .index-on-text { display: none; }
</style>
<script>
  document.addEventListener('change', function (e) {
    if (e.target.id !== 'indexed') return;
    var box = e.target.closest('[data-index-box]');
    box.classList.toggle('is-on', e.target.checked);
    box.classList.toggle('is-off', !e.target.checked);
  });
</script>
