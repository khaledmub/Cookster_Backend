(function ($, window, document) {
  'use strict';

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var touch = window.matchMedia('(pointer: coarse)').matches;

  function pageTransition() {
    var $el = $('.ck-page-transition');
    if (!$el.length) return;
    $el.addClass('is-entering');

    $(document).on('click', 'a[href]', function (e) {
      if (reduced) return;
      var href = this.getAttribute('href');
      if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;
      if (this.target === '_blank' || this.hasAttribute('download') || this.getAttribute('data-bs-toggle')) return;
      if (/^(mailto:|tel:)/.test(href)) return;
      var url;
      try { url = new URL(href, window.location.origin); } catch (err) { return; }
      if (url.origin !== window.location.origin) return;
      if (url.pathname === window.location.pathname && url.search === window.location.search) return;
      e.preventDefault();
      $el.removeClass('is-entering').addClass('is-leaving');
      window.setTimeout(function () { window.location.href = url.href; }, 520);
    });
  }

  function initLenis() {
    if (reduced || typeof Lenis === 'undefined') return null;
    var lenis = new Lenis({ smoothWheel: true, lerp: 0.08 });
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
      gsap.ticker.lagSmoothing(0);
    } else {
      (function raf(t) { lenis.raf(t); requestAnimationFrame(raf); })(0);
    }
    return lenis;
  }

  function showEl(el) {
    el.classList.add('is-shown', 'is-inview');
    el.style.opacity = '1';
    el.style.transform = 'none';
    el.style.clipPath = 'none';
  }

  function reveals() {
    var nodes = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
    if (reduced) {
      nodes.forEach(showEl);
      return;
    }

    document.documentElement.classList.add('js-reveal-ready');

    // Always ensure above-the-fold content becomes visible quickly
    window.setTimeout(function () {
      nodes.forEach(function (el) {
        var rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.95) showEl(el);
      });
    }, 80);

    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
      if (!('IntersectionObserver' in window)) {
        nodes.forEach(showEl);
        return;
      }
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { showEl(en.target); io.unobserve(en.target); }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -5% 0px' });
      nodes.forEach(function (el) { io.observe(el); });
      return;
    }

    gsap.registerPlugin(ScrollTrigger);
    nodes.forEach(function (el, i) {
      var dir = el.getAttribute('data-reveal') || 'up';
      var from = { autoAlpha: 0, y: 48 };
      if (dir === 'left') from = { autoAlpha: 0, x: -56 };
      if (dir === 'right') from = { autoAlpha: 0, x: 56 };
      if (dir === 'scale') from = { autoAlpha: 0, scale: 0.9 };
      if (dir === 'clip') from = { autoAlpha: 1, clipPath: 'inset(100% 0 0 0)' };

      gsap.fromTo(el, from, {
        autoAlpha: 1,
        x: 0,
        y: 0,
        scale: 1,
        clipPath: 'inset(0% 0 0 0)',
        duration: 1,
        delay: (i % 5) * 0.05,
        ease: 'power3.out',
        onStart: function () { el.classList.add('is-shown'); },
        onComplete: function () { showEl(el); },
        scrollTrigger: {
          trigger: el,
          start: 'top 92%',
          once: true,
        },
      });
    });

    gsap.utils.toArray('[data-parallax]').forEach(function (el) {
      var y = parseFloat(el.getAttribute('data-parallax')) || 40;
      gsap.to(el, { y: y, ease: 'none', scrollTrigger: { trigger: el, scrub: true } });
    });

    // Journey horizontal scroll is vanilla (see custom.js) — no GSAP pin
    // Hero icons float via CSS only

    // Hero intro
    var heroTitle = document.querySelector('.fu-hero__title');
    if (heroTitle) {
      gsap.fromTo('.fu-hero__title, .fu-hero__sub, .fu-hero__actions',
        { autoAlpha: 0, y: 30 },
        { autoAlpha: 1, y: 0, duration: 1, stagger: 0.12, ease: 'power3.out', delay: 0.15 }
      );
    }
  }

  function magnetic() {
    if (reduced || touch) return;
    $('.ck-btn--magnetic').each(function () {
      var btn = this;
      $(btn).on('mousemove', function (e) {
        var r = btn.getBoundingClientRect();
        btn.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * 0.2) + 'px,' + ((e.clientY - r.top - r.height / 2) * 0.25) + 'px)';
      });
      $(btn).on('mouseleave', function () { btn.style.transform = ''; });
    });
  }

  // Custom cursor removed — was leaving a yellow ring on the page

  $(function () {
    pageTransition();
    initLenis();
    reveals();
    magnetic();
  });
})(jQuery, window, document);
