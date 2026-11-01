/*
 * Local replacements for behaviour the page used to get from Avada scripts
 * hot-linked from another site (those scripts are no longer reachable).
 */
(function () {
  'use strict';

  // Hamburger / flyout menu
  function setMenu(header, open) {
    header.classList.toggle('fusion-flyout-active', open);
    header.classList.toggle('fusion-flyout-menu-active', open);
    document.body.classList.toggle('fab-menu-open', open);
    var toggle = header.querySelector('.fusion-flyout-menu-toggle');
    if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  document.addEventListener('click', function (e) {
    var toggle = e.target.closest('.fusion-flyout-menu-toggle');
    if (toggle) {
      var header = toggle.closest('.fusion-header-has-flyout-menu');
      if (header) {
        e.preventDefault();
        setMenu(header, !header.classList.contains('fusion-flyout-active'));
      }
      return;
    }
    // Close when the dimmed background or a menu link is clicked
    var open = document.querySelector('.fusion-header-has-flyout-menu.fusion-flyout-active');
    if (open && (e.target.closest('.fusion-flyout-menu-bg') || e.target.closest('.fusion-flyout-menu a'))) {
      setMenu(open, false);
    }
  });

  document.addEventListener('keydown', function (e) {
    var open = document.querySelector('.fusion-header-has-flyout-menu.fusion-flyout-active');
    if (open && e.key === 'Escape') setMenu(open, false);
  });

  // Image carousels (e.g. Before / After gallery)
  function initCarousels() {
    if (typeof window.Swiper !== 'function') return;
    document.querySelectorAll('.awb-swiper-carousel').forEach(function (el) {
      if (el.swiper) return;
      var scope = el.parentElement || el;
      var columns = parseInt(el.getAttribute('data-columns'), 10) || 1;
      var margin = parseInt(el.getAttribute('data-itemmargin'), 10) || 0;
      var options = {
        slidesPerView: 1,
        spaceBetween: margin,
        loop: el.querySelectorAll('.swiper-slide').length > columns,
        navigation: {
          nextEl: scope.querySelector('.awb-swiper-button-next'),
          prevEl: scope.querySelector('.awb-swiper-button-prev')
        },
        breakpoints: { 800: { slidesPerView: columns } }
      };
      if (el.getAttribute('data-autoplay') === 'yes') {
        options.autoplay = { delay: 4000, disableOnInteraction: false };
      }
      new window.Swiper(el, options);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCarousels);
  } else {
    initCarousels();
  }
})();
