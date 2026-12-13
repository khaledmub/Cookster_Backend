// Tooltip
$(function () {
  $('[data-bs-toggle="tooltip"]').tooltip();
});

// Header scroll
$(window).on('scroll', function () {
  var scroll = $(window).scrollTop();
  $('.ck-header').toggleClass('is-scrolled', scroll > 12);
}).trigger('scroll');

// Back to top
var back_to_top_btn = $('#back_to_top_btn');
$(window).on('scroll', function () {
  back_to_top_btn.toggleClass('show', $(window).scrollTop() > 300);
});
back_to_top_btn.on('click', function (e) {
  e.preventDefault();
  $('html, body').animate({ scrollTop: 0 }, 320);
});

// Mobile navigation
$(function () {
  var $nav = $('#ckMobileNav');
  var $toggle = $('#ckNavToggle');
  var $close = $('#ckNavClose');

  function openNav() {
    $nav.addClass('is-open').attr('aria-hidden', 'false');
    $toggle.addClass('is-open').attr('aria-expanded', 'true');
    $('body').addClass('ck-nav-open');
  }
  function closeNav() {
    $nav.removeClass('is-open').attr('aria-hidden', 'true');
    $toggle.removeClass('is-open').attr('aria-expanded', 'false');
    $('body').removeClass('ck-nav-open');
  }

  $toggle.on('click', function () {
    $nav.hasClass('is-open') ? closeNav() : openNav();
  });
  $close.on('click', closeNav);
  $nav.find('a').on('click', closeNav);
});

// Legal TOC (keeps full-width article when no headings)
$(function () {
  var $toc = $('#ckLegalToc');
  var $layout = $('#ckLegalLayout');
  var $body = $('.ck-legal__body, .lg-body');
  if (!$toc.length || !$body.length) return;

  var $headings = $body.find('h2, h3');
  // CMS often uses bold-only paragraphs as section titles (البند / Article…)
  if (!$headings.length) {
    $body.find('p > strong:only-child').each(function () {
      var text = $(this).text().replace(/\u00a0/g, ' ').trim();
      // no \\b — word boundaries don't work reliably with Arabic
      if (!/^(البند|المادة|الفصل|Article|Section|Clause)/i.test(text)) return;
      if (text.length > 140) return;
      var $h = $('<h2></h2>').text(text);
      $(this).closest('p').replaceWith($h);
    });
    $headings = $body.find('h2, h3');
  }

  if (!$headings.length) {
    $toc.attr('hidden', true);
    $layout.addClass('lg-layout--solo');
    return;
  }

  var $list = $('<ul class="ck-legal__toc-list" style="list-style:none;padding:0;margin:0"></ul>');
  $headings.each(function (index) {
    var $h = $(this);
    if (!$h.attr('id')) $h.attr('id', 'ck-section-' + (index + 1));
    $list.append('<li><a href="#' + $h.attr('id') + '">' + $h.text() + '</a></li>');
  });
  $toc.append($list);
  $toc.removeAttr('hidden');
  $layout.removeClass('lg-layout--solo');
});

// Reading progress (legal pages)
$(function () {
  var bar = document.getElementById('ckReadProgress');
  if (!bar) return;
  // Unhide on legal pages
  if (document.querySelector('.ck-legal, .lg-hero')) {
    bar.hidden = false;
  }
  $(window).on('scroll', function () {
    if (bar.hidden) return;
    var h = document.documentElement;
    var max = h.scrollHeight - h.clientHeight;
    bar.style.width = (max > 0 ? (h.scrollTop / max) * 100 : 0) + '%';
  });
});

// Discover Taste — vanilla fade slider + IO reveal + soft parallax
(function () {
  var section = document.querySelector('[data-discover-section]');
  if (!section) return;

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var slides = Array.prototype.slice.call(section.querySelectorAll('[data-discover-slide]'));
  var dotsNav = section.querySelector('[data-discover-dots]');
  var mobileMq = window.matchMedia('(max-width: 991px)');
  // Mobile: every 2s · Desktop: every 4s
  function getInterval() { return mobileMq.matches ? 2000 : 4000; }
  var INTERVAL = getInterval();
  var index = 0;
  var timer = null;
  var progressEls = [];
  if (!reduced) section.classList.add('js-motion');
  function syncSlideMs() {
    INTERVAL = getInterval();
    section.style.setProperty('--fd-slide-ms', INTERVAL + 'ms');
  }
  syncSlideMs();

  function buildDots() {
    if (!dotsNav || !slides.length) return;
    dotsNav.innerHTML = '';
    progressEls = [];
    slides.forEach(function (_, i) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'fu-discover-dots__btn' + (i === 0 ? ' is-active' : '');
      btn.setAttribute('aria-label', 'Slide ' + (i + 1));
      if (i === 0) btn.setAttribute('aria-current', 'true');
      var bar = document.createElement('span');
      bar.className = 'fu-discover-dots__progress';
      bar.setAttribute('aria-hidden', 'true');
      btn.appendChild(bar);
      btn.addEventListener('click', function () { goTo(i, true); });
      dotsNav.appendChild(btn);
      progressEls.push(bar);
    });
  }

  function goTo(i, user) {
    if (!slides.length) return;
    slides[index].classList.remove('is-active');
    slides[index].setAttribute('aria-hidden', 'true');
    var dots = dotsNav ? dotsNav.querySelectorAll('.fu-discover-dots__btn') : [];
    if (dots[index]) {
      dots[index].classList.remove('is-active');
      dots[index].removeAttribute('aria-current');
    }
    // restart progress animation on outgoing bar
    if (progressEls[index]) {
      var old = progressEls[index];
      old.style.animation = 'none';
      void old.offsetWidth;
      old.style.animation = '';
    }

    index = (i + slides.length) % slides.length;
    slides[index].classList.add('is-active');
    slides[index].setAttribute('aria-hidden', 'false');
    if (dots[index]) {
      dots[index].classList.add('is-active');
      dots[index].setAttribute('aria-current', 'true');
      if (progressEls[index]) {
        var bar = progressEls[index];
        bar.style.animation = 'none';
        void bar.offsetWidth;
        bar.style.animation = '';
      }
    }
    if (user) restart();
  }

  function next() { goTo(index + 1, false); }

  function restart() {
    clearInterval(timer);
    if (reduced || slides.length < 2) return;
    timer = setInterval(next, INTERVAL);
  }

  buildDots();
  if (!reduced && slides.length > 1) {
    timer = setInterval(next, INTERVAL);
    // Pause only on real hover (desktop), not sticky touch/hover on phones
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
      section.addEventListener('mouseenter', function () { clearInterval(timer); });
      section.addEventListener('mouseleave', restart);
    }
    if (mobileMq.addEventListener) {
      mobileMq.addEventListener('change', function () {
        syncSlideMs();
        restart();
      });
    }
  } else if (progressEls[0]) {
    progressEls[0].style.width = '100%';
  }

  // IntersectionObserver reveal (+ safety timeout)
  var revealed = false;
  function reveal() {
    if (revealed) return;
    revealed = true;
    section.classList.add('is-inview');
  }
  function isNearViewport() {
    var r = section.getBoundingClientRect();
    return r.top < window.innerHeight * 0.95 && r.bottom > 24;
  }
  if (reduced) {
    reveal();
  } else {
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            reveal();
            io.disconnect();
          }
        });
      }, { threshold: 0.05, rootMargin: '80px 0px' });
      io.observe(section);
    }
    if (isNearViewport()) reveal();
    window.addEventListener('scroll', function onScroll() {
      if (isNearViewport()) {
        reveal();
        window.removeEventListener('scroll', onScroll);
      }
    }, { passive: true });
    window.setTimeout(reveal, 1800); // never leave section dimmed
  }

  // Soft parallax on floating cards (transform only)
  if (!reduced) {
    var floats = section.querySelectorAll('[data-discover-float]');
    if (floats.length) {
      window.addEventListener('scroll', function () {
        var rect = section.getBoundingClientRect();
        var mid = window.innerHeight * 0.5;
        var delta = (rect.top + rect.height * 0.5 - mid) * 0.04;
        floats.forEach(function (el, i) {
          var dir = i % 2 === 0 ? 1 : -1;
          el.style.setProperty('--fd-par', (delta * dir).toFixed(1) + 'px');
        });
      }, { passive: true });
    }
  }
})();

// Kitchen → Screen: arrow navigation only (no page-wheel hijack)
(function () {
  var scroller = document.querySelector('[data-journey-scroller]');
  var btnPrev = document.querySelector('[data-journey-prev]');
  var btnNext = document.querySelector('[data-journey-next]');
  if (!scroller || !btnPrev || !btnNext) return;

  var cards = Array.prototype.slice.call(scroller.querySelectorAll('.fu-journey__card'));
  if (!cards.length) return;

  var rtl = getComputedStyle(scroller).direction === 'rtl';
  var index = 0;

  function cardStep() {
    var card = cards[0];
    var styles = getComputedStyle(scroller.querySelector('.fu-journey__track'));
    var gap = parseFloat(styles.columnGap || styles.gap) || 20;
    return card.getBoundingClientRect().width + gap;
  }

  function maxIndex() {
    var step = cardStep();
    if (step <= 0) return 0;
    var visible = Math.max(1, Math.round(scroller.clientWidth / step));
    return Math.max(0, cards.length - visible);
  }

  function scrollToIndex(i, smooth) {
    index = Math.max(0, Math.min(i, maxIndex()));
    var step = cardStep();
    // Chrome RTL uses negative scrollLeft; LTR uses positive
    var target = rtl ? -(index * step) : (index * step);
    scroller.scrollTo({ left: target, behavior: smooth === false ? 'auto' : 'smooth' });
    btnPrev.disabled = index <= 0;
    btnNext.disabled = index >= maxIndex();
  }

  btnPrev.addEventListener('click', function () { scrollToIndex(index - 1); });
  btnNext.addEventListener('click', function () { scrollToIndex(index + 1); });

  // Keep index in sync if user swipe-scrolls on touch
  scroller.addEventListener('scroll', function () {
    var step = cardStep();
    if (step <= 0) return;
    var raw = rtl ? -scroller.scrollLeft : scroller.scrollLeft;
    index = Math.max(0, Math.min(maxIndex(), Math.round(raw / step)));
    btnPrev.disabled = index <= 0;
    btnNext.disabled = index >= maxIndex();
  }, { passive: true });

  window.addEventListener('resize', function () { scrollToIndex(index, false); });
  scrollToIndex(0, false);
})();

// Contact form (preserve selectors + endpoint)
$(document).ready(function () {
  var baseurl = $('#baseurl').val();
  $('#contact_btn_submit').on('click', function (e) {
    e.preventDefault();
    var name = $('#contactForm').find('input[name="name"]').val();
    var email = $('#contactForm').find('input[name="email"]').val();
    var phone = $('#contactForm').find('input[name="phone"]').val();
    var message = $('#contactForm').find('textarea[name="message"]').val();
    if (name === '' || email === '' || phone === '' || message === '') {
      swal.fire({
        title: $('#error_translated_text').val(),
        text: $('#please_fill_all_the_fields_translated_text').val(),
        icon: 'error',
        confirmButtonText: $('#ok_translated_text').val(),
      });
      return;
    }
    $('#contact_btn_submit').prop('disabled', true);
    $.ajax({
      url: baseurl + 'ajax/submit_contact_us',
      type: 'POST',
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      data: { name: name, email: email, phone: phone, message: message },
      success: function (data) {
        $('#contact_btn_submit').prop('disabled', false);
        if (data.status === true) {
          $('#contactForm')[0].reset();
          swal.fire({
            title: $('#success_translated_text').val(),
            text: data.message,
            icon: 'success',
            confirmButtonText: $('#ok_translated_text').val(),
          });
        } else if (data.status === false) {
          swal.fire({
            title: $('#error_translated_text').val(),
            text: data.message,
            icon: 'error',
            confirmButtonText: $('#ok_translated_text').val(),
          });
        }
      },
      error: function () {
        $('#contact_btn_submit').prop('disabled', false);
      },
    });
  });
});
