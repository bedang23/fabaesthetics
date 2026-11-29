{{-- Anti-spam: honeypot + timing token. Works without JS. No ids, so several forms can share a page. --}}
<div class="hp-wrap" aria-hidden="true" style="position:absolute !important;left:-9999px !important;top:-9999px !important;width:1px;height:1px;overflow:hidden;">
    <label>Leave this field empty <input type="text" name="hp_field" tabindex="-1" autocomplete="off" value=""></label>
</div>
<input type="hidden" name="_ft" value="{{ encrypt(time()) }}">
