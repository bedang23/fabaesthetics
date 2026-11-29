/* Fab Aesthetics — Design 1. Vanilla JS, progressive enhancement only. */
(function () {
  'use strict';
  var doc = document.documentElement;
  doc.classList.add('js');

  /* Sticky header shadow */
  var header = document.querySelector('[data-header]');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Mega menu: click/keyboard support in addition to hover */
  document.querySelectorAll('.has-mega').forEach(function (item) {
    var trigger = item.querySelector('.mega-trigger');
    var set = function (open) { item.classList.toggle('is-open', open); trigger.setAttribute('aria-expanded', open ? 'true' : 'false'); };
    item.addEventListener('mouseenter', function () { set(true); });
    item.addEventListener('mouseleave', function () { set(false); });
    item.addEventListener('focusout', function (e) { if (!item.contains(e.relatedTarget)) set(false); });
    item.addEventListener('keydown', function (e) { if (e.key === 'Escape') { set(false); trigger.focus(); } });
    trigger.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); set(true); var first = item.querySelector('.mega a'); if (first) first.focus(); }
    });
  });

  /* Mobile drawer */
  var drawer = document.getElementById('drawer');
  var opener = document.querySelector('[data-menu-open]');
  function closeDrawer() {
    if (!drawer || drawer.hidden) return;
    drawer.hidden = true;
    document.body.style.overflow = '';
    if (opener) { opener.setAttribute('aria-expanded', 'false'); opener.focus(); }
  }
  if (drawer && opener) {
    opener.addEventListener('click', function () {
      drawer.hidden = false;
      document.body.style.overflow = 'hidden';
      opener.setAttribute('aria-expanded', 'true');
      var close = drawer.querySelector('[data-menu-close]');
      if (close) close.focus();
    });
    drawer.addEventListener('click', function (e) {
      if (e.target === drawer || e.target.closest('[data-menu-close]') || e.target.closest('a[href]')) closeDrawer();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeDrawer(); });
  }

  /* "Book" buttons → nearest booking form on the page, else the contact page */
  /* Design 5: every [data-book] opens the booking pop-up (treatment pre-selected via data-treatment) */
  var modal = document.getElementById('book-modal');
  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-book]');
    if (!a) return;
    if (modal && typeof modal.showModal === 'function') {
      e.preventDefault();
      closeDrawer();
      var sel = modal.querySelector('select[name="treatment"]');
      var t = a.getAttribute('data-treatment');
      if (sel) {
        if (t) {
          var found = Array.prototype.some.call(sel.options, function (o) { return o.value === t; });
          if (!found) { var o = document.createElement('option'); o.value = o.textContent = t; sel.appendChild(o); }
          sel.value = t;
        } else { sel.value = ''; }
      }
      modal.showModal();
      var first = modal.querySelector('input[name="name"]');
      if (first) setTimeout(function () { first.focus(); }, 60);
      return;
    }
    var target = document.getElementById('book');
    if (!target) return;
    e.preventDefault();
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
  if (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal || e.target.closest('[data-modal-close]')) modal.close();
    });
  }

  /* Design 5: treatment menu filter chips (+ #category in the URL) */
  document.querySelectorAll('[data-menu-filter]').forEach(function (menu) {
    var chips = menu.querySelectorAll('[data-filter]');
    var cards = menu.querySelectorAll('[data-cat]');
    function apply(cat) {
      var ok = false;
      chips.forEach(function (c) { if (c.getAttribute('data-filter') === cat) ok = true; });
      if (!ok) cat = 'all';
      chips.forEach(function (c) {
        var on = c.getAttribute('data-filter') === cat;
        c.classList.toggle('is-active', on); c.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      cards.forEach(function (card) { card.hidden = cat !== 'all' && card.getAttribute('data-cat') !== cat; });
      var grid = menu.querySelector('.menu-grid'); if (grid) grid.classList.toggle('is-filtered', cat !== 'all');
      return cat;
    }
    chips.forEach(function (c) { c.addEventListener('click', function () { apply(c.getAttribute('data-filter')); }); });
    function fromHash() {
      var h = location.hash.replace('#', '');
      if (!h) return;
      if (apply(h) === h) menu.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    fromHash();
    window.addEventListener('hashchange', fromHash);
    /* Concern bar on the same page filters in place */
    document.querySelectorAll('[data-filter-link]').forEach(function (l) {
      l.addEventListener('click', function (e) {
        e.preventDefault();
        apply(l.getAttribute('data-filter-link'));
        menu.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });
  });

  /* Design 5: hero clinic-photo crossfade */
  var slides = document.querySelectorAll('[data-slides] .hero-slide');
  var dots = document.querySelectorAll('[data-slides] .hero-dots span');
  if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var cur = 0;
    setInterval(function () {
      slides[cur].classList.remove('is-active'); if (dots[cur]) dots[cur].classList.remove('is-active');
      cur = (cur + 1) % slides.length;
      slides[cur].classList.add('is-active'); if (dots[cur]) dots[cur].classList.add('is-active');
    }, 5000);
  }

  /* Accessible tabs */
  document.querySelectorAll('[data-tabs]').forEach(function (wrap) {
    var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[role="tab"]'));
    function select(tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
        var panel = document.getElementById(t.getAttribute('aria-controls'));
        if (panel) panel.hidden = !on;
      });
      if (focus) tab.focus();
    }
    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { select(tab); });
      tab.addEventListener('keydown', function (e) {
        var next = null;
        if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
        if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
        if (e.key === 'Home') next = tabs[0];
        if (e.key === 'End') next = tabs[tabs.length - 1];
        if (next) { e.preventDefault(); select(next, true); }
      });
    });
  });

  /* YouTube facades → iframe only after a click */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-yt]');
    if (!btn) return;
    var iframe = document.createElement('iframe');
    iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(btn.getAttribute('data-yt')) + '?autoplay=1&rel=0&modestbranding=1';
    iframe.title = btn.getAttribute('data-title') || 'YouTube video';
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
    iframe.allowFullscreen = true;
    btn.replaceWith(iframe);
    if (typeof gtag === 'function') gtag('event', 'video_play', { video_id: btn.getAttribute('data-yt') });
  });

  /* Google Map facade */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-map-load]');
    if (!btn) return;
    var box = btn.closest('[data-map]');
    var iframe = document.createElement('iframe');
    iframe.src = box.getAttribute('data-map');
    iframe.title = 'Fab Aesthetics on Google Maps';
    iframe.loading = 'lazy';
    iframe.referrerPolicy = 'no-referrer-when-downgrade';
    box.innerHTML = '';
    box.appendChild(iframe);
  });

  /* Lightbox for before/after images */
  var lb = document.getElementById('lightbox');
  if (lb && typeof lb.showModal === 'function') {
    var img = document.getElementById('lightboxImg'), cap = document.getElementById('lightboxCap');
    document.addEventListener('click', function (e) {
      var t = e.target.closest('[data-lightbox]');
      if (t) {
        img.src = t.getAttribute('data-lightbox');
        img.alt = t.getAttribute('data-caption') || '';
        cap.textContent = t.getAttribute('data-caption') || '';
        lb.showModal();
        return;
      }
      if (e.target === lb || e.target.closest('[data-lightbox-close]')) lb.close();
    });
  }

  /* Forms: native validation messages, no double submits, jump to server errors */
  document.querySelectorAll('form[data-lead]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!form.checkValidity()) { e.preventDefault(); form.reportValidity(); return; }
      var btn = form.querySelector('button[type="submit"]');
      if (btn) { btn.disabled = true; btn.textContent = 'Sending…'; }
    });
  });
  var alertBox = document.querySelector('.form-alert');
  if (alertBox) alertBox.scrollIntoView({ block: 'center' });

  /* Gentle reveal for content below the fold */
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.section-head, .t-card, .b-card, .review-card, .rating-card, .video-card, .result, .group-card, .celeb, .contact-card, .signature-list li, .lp-group').forEach(function (el) {
      if (el.getBoundingClientRect().top > window.innerHeight) { el.setAttribute('data-reveal', ''); io.observe(el); }
    });
  }
})();
