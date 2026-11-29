{{-- SEO sidebar for service / blog forms. Expects $record (nullable) and $type ('service'|'blog'). --}}
@php
  $v = fn ($field) => old($field, $record->{$field} ?? '');
  $base = $type === 'service' ? url('services/' . ($record->category ?? 'skin-treatment')) : url('blogs/' . ($record->category ?? 'skin-treatment'));
@endphp
<div class="card">
  <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-search mr-1"></i> SEO</h3></div>
  <div class="card-body">
    <div class="seo-preview mb-3" aria-hidden="true">
      <div class="seo-preview-url" id="seoPrevUrl">{{ $base }}/{{ $record->slug ?? 'your-page' }}</div>
      <div class="seo-preview-title" id="seoPrevTitle">{{ $v('seo_title') ?: ($record->title ?? 'Page title') }}</div>
      <div class="seo-preview-desc" id="seoPrevDesc">{{ $v('seo_description') ?: 'Meta description shown in Google results.' }}</div>
    </div>
    <div class="form-group">
      <label>SEO Title <small class="text-muted" data-count-for="seo_title" data-max="60"></small></label>
      <input type="text" name="seo_title" id="seo_title" value="{{ $v('seo_title') }}" class="form-control" maxlength="120">
      <small class="form-text-help">Aim for 50–60 characters. Put the main keyword first, e.g. “Hydrafacial in Andheri West, Mumbai | Fab Aesthetics”.</small>
    </div>
    <div class="form-group">
      <label>Meta Description <small class="text-muted" data-count-for="seo_description" data-max="160"></small></label>
      <textarea class="form-control" name="seo_description" id="seo_description" rows="3" maxlength="320">{{ $v('seo_description') }}</textarea>
      <small class="form-text-help">120–160 characters with a clear call to action.</small>
    </div>
    <div class="form-group">
      <label>Focus Keyword</label>
      <input type="text" name="focus_keyword" value="{{ $v('focus_keyword') }}" class="form-control" placeholder="e.g. hydrafacial in mumbai">
    </div>
    <div class="form-group">
      <label>Short Summary (excerpt)</label>
      <textarea class="form-control" name="excerpt" rows="3" maxlength="400" placeholder="1–2 sentences shown on cards and listings.">{{ $v('excerpt') }}</textarea>
    </div>
    <div class="form-group">
      <label>Featured Image Alt Text</label>
      <input type="text" name="image_alt" value="{{ $v('image_alt') }}" class="form-control" placeholder="Describe the image for Google Images & screen readers">
    </div>
    <div class="form-group">
      <label>Social Share Image <small class="text-muted">(optional, 1200×630)</small></label>
      @if(!empty($record->og_image))
        <div class="d-flex align-items-center mb-1">
          <img src="{{ asset($record->og_image) }}" alt="" style="height:42px;border-radius:4px" class="mr-2">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="og_image_remove" name="og_image_remove" value="1">
            <label class="custom-control-label small" for="og_image_remove">Remove</label>
          </div>
        </div>
      @endif
      <input type="file" class="form-control-file" name="og_image" accept="image/jpeg,image/png,image/webp">
      <small class="form-text-help">Shown when the page is shared on WhatsApp, Facebook, etc. Leave empty to use the featured image.</small>
    </div>
    <div class="form-group">
      <label>Canonical URL <small class="text-muted">(optional)</small></label>
      <input type="url" name="canonical_url" value="{{ $v('canonical_url') }}" class="form-control" placeholder="Leave empty to use this page's own URL">
    </div>
    @include('admin.partials.index-switches', [
      'noindex' => (bool) old('noindex', $record ? $record->noindex : true),
      'done'    => (bool) old('seo_done', !empty($record->seo_reviewed_at)),
      'doneAt'  => $record->seo_reviewed_at ?? null,
      'isNew'   => !$record,
    ])
  </div>
</div>

@if($type === 'service')
<div class="card">
  <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-info-circle mr-1"></i> Treatment at a glance</h3></div>
  <div class="card-body">
    <small class="form-text-help d-block mb-2">Optional — shown as a quick-facts box on the treatment page. Leave blank to hide.</small>
    <div class="form-group"><label>Starting price</label><input type="text" name="price_from" value="{{ $v('price_from') }}" class="form-control" placeholder="e.g. ₹4,999"></div>
    <div class="form-group"><label>Session duration</label><input type="text" name="duration" value="{{ $v('duration') }}" class="form-control" placeholder="e.g. 45–60 minutes"></div>
    <div class="form-group"><label>Recommended sessions</label><input type="text" name="sessions" value="{{ $v('sessions') }}" class="form-control" placeholder="e.g. 4–6 sessions, 3 weeks apart"></div>
    <div class="form-group mb-0"><label>Downtime</label><input type="text" name="downtime" value="{{ $v('downtime') }}" class="form-control" placeholder="e.g. None"></div>
  </div>
</div>
@else
<div class="card">
  <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-user-md mr-1"></i> Author (E-E-A-T)</h3></div>
  <div class="card-body">
    <div class="form-group"><label>Author</label><input type="text" name="author_name" value="{{ $v('author_name') }}" class="form-control" placeholder="{{ config('clinic.doctor.name') }}"></div>
    <div class="form-group mb-0"><label>Medically reviewed by</label><input type="text" name="reviewed_by" value="{{ $v('reviewed_by') }}" class="form-control" placeholder="e.g. Dr. Samreen Khan"></div>
  </div>
</div>
@endif

<script>
  (function () {
    function bind(id, target, fallback) {
      var el = document.getElementById(id), out = document.getElementById(target);
      if (!el || !out) return;
      var counter = document.querySelector('[data-count-for="' + id + '"]');
      var max = counter ? +counter.getAttribute('data-max') : 0;
      function update() {
        out.textContent = el.value || (fallback && fallback()) || '';
        if (counter) {
          counter.textContent = '(' + el.value.length + '/' + max + ')';
          counter.style.color = el.value.length > max ? '#c0392b' : (el.value.length >= max * 0.7 ? '#1e8449' : '');
        }
      }
      el.addEventListener('input', update); update();
    }
    document.addEventListener('DOMContentLoaded', function () {
      var title = document.getElementById('title'), slug = document.getElementById('slug'), url = document.getElementById('seoPrevUrl');
      bind('seo_title', 'seoPrevTitle', function () { return title ? title.value : ''; });
      bind('seo_description', 'seoPrevDesc');
      if (slug && url) slug.addEventListener('input', function () { url.textContent = url.textContent.replace(/[^/]*$/, slug.value); });
    });
  })();
</script>
<style>
  .seo-preview { border: 1px solid #e3e3e3; border-radius: 8px; padding: 10px 12px; background: #fff; font-family: Arial, sans-serif; }
  .seo-preview-url { color: #1a7f37; font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .seo-preview-title { color: #1a0dab; font-size: 17px; line-height: 1.3; margin: 2px 0; }
  .seo-preview-desc { color: #4d5156; font-size: 13px; line-height: 1.45; }
</style>
