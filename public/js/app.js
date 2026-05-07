/* ================================================================
   TAJ TECHNOLOGY LTD — MAIN JS
   ================================================================ */

(function () {
  'use strict';

  /* ──────────────────────────────────────────────────────────────
     HELPERS
  ────────────────────────────────────────────────────────────── */
  function qs(sel, ctx)  { return (ctx || document).querySelector(sel); }
  function qsa(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

  /* ──────────────────────────────────────────────────────────────
     1. NAVBAR — scroll shrink + active link
  ────────────────────────────────────────────────────────────── */
  var nav      = qs('#mainNav');
  var navLinks = qsa('.nav-link');
  var sections = qsa('section[id]');

  function updateNav () {
    var y = window.pageYOffset;

    /* shrink */
    if (nav) nav.classList.toggle('scrolled', y > 60);

    /* active link */
    sections.forEach(function (sec) {
      var navH   = nav ? nav.offsetHeight : 76;
      var top    = sec.offsetTop - navH - 10;
      var bottom = top + sec.offsetHeight;
      if (y >= top && y < bottom) {
        navLinks.forEach(function (l) { l.classList.remove('active'); });
        var lnk = qs('.nav-link[href="#' + sec.id + '"]');
        if (lnk) lnk.classList.add('active');
      }
    });
  }

  window.addEventListener('scroll', updateNav, { passive: true });
  updateNav();

  /* ──────────────────────────────────────────────────────────────
     2. SMOOTH SCROLL (all anchors)
  ────────────────────────────────────────────────────────────── */
  document.addEventListener('click', function (e) {
    var link = e.target.closest('a[href^="#"]');
    if (!link) return;
    var target = qs(link.getAttribute('href'));
    if (!target) return;
    e.preventDefault();
    var offset = (nav ? nav.offsetHeight : 76);
    var top    = target.getBoundingClientRect().top + window.pageYOffset - offset;
    window.scrollTo({ top: top, behavior: 'smooth' });
    closeMobileMenu();
  });

  /* ──────────────────────────────────────────────────────────────
     3. MOBILE MENU
  ────────────────────────────────────────────────────────────── */
  var hamburger  = qs('#hamburger');
  var mobileMenu = qs('#mobileMenu');
  var mobileClose= qs('#mobileClose');

  function openMobileMenu () {
    if (hamburger)  hamburger.classList.add('open');
    if (mobileMenu) mobileMenu.classList.add('open');
    if (nav) nav.style.zIndex = '998';
    document.body.style.overflow = 'hidden';
  }
  function closeMobileMenu () {
    if (hamburger)  hamburger.classList.remove('open');
    if (mobileMenu) mobileMenu.classList.remove('open');
    if (nav) nav.style.zIndex = '';
    document.body.style.overflow = '';
  }
  if (hamburger)   hamburger.addEventListener('click',  openMobileMenu);
  if (mobileClose) mobileClose.addEventListener('click', closeMobileMenu);
  document.addEventListener('click', function (e) {
    if (mobileMenu && mobileMenu.classList.contains('open')) {
      if (!mobileMenu.contains(e.target) && !hamburger.contains(e.target)) {
        closeMobileMenu();
      }
    }
  });

  /* ──────────────────────────────────────────────────────────────
     4. HERO SLIDER
  ────────────────────────────────────────────────────────────── */
  (function initHeroSlider () {
    var slides    = qsa('.hero-slide');
    var dotTrack  = qs('#heroDotTrack');
    if (!slides.length) return;

    var current = 0;
    var timer;

    /* build dots */
    if (dotTrack) {
      slides.forEach(function (_, i) {
        var d = document.createElement('button');
        d.className = 'hero-dot' + (i === 0 ? ' active' : '');
        d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        d.addEventListener('click', function () { goTo(i); resetTimer(); });
        dotTrack.appendChild(d);
      });
    }

    function goTo (n) {
      slides[current].classList.remove('active');
      var dots = qsa('.hero-dot', dotTrack);
      if (dots[current]) dots[current].classList.remove('active');

      current = (n + slides.length) % slides.length;

      slides[current].classList.add('active');
      if (dots[current]) dots[current].classList.add('active');
    }
    function next () { goTo(current + 1); }

    function resetTimer () {
      clearInterval(timer);
      timer = setInterval(next, 5500);
    }

    var heroSlider = qs('.hero-slider');
    if (heroSlider) {
      heroSlider.addEventListener('mouseenter', function () { clearInterval(timer); });
      heroSlider.addEventListener('mouseleave', resetTimer);
    }

    resetTimer();
  }());

  /* ──────────────────────────────────────────────────────────────
     5. BANNER SLIDER (mid-page)
  ────────────────────────────────────────────────────────────── */
  (function initBannerSlider () {
    var slides      = qsa('.banner-slide');
    var dotsWrap    = qs('#bannerDots');
    var btnNext     = qs('#bannerNext');
    var btnPrev     = qs('#bannerPrev');
    if (!slides.length) return;

    var current = 0;
    var timer;

    /* dots */
    if (dotsWrap) {
      slides.forEach(function (_, i) {
        var d = document.createElement('button');
        d.className = 'slide-dot' + (i === 0 ? ' active' : '');
        d.setAttribute('aria-label', 'Banner slide ' + (i + 1));
        d.addEventListener('click', function () { goTo(i); resetTimer(); });
        dotsWrap.appendChild(d);
      });
    }

    function goTo (n) {
      slides[current].classList.remove('active');
      var dots = qsa('.slide-dot', dotsWrap);
      if (dots[current]) dots[current].classList.remove('active');
      current = (n + slides.length) % slides.length;
      slides[current].classList.add('active');
      if (dots[current]) dots[current].classList.add('active');
    }
    function next () { goTo(current + 1); }
    function prev () { goTo(current - 1); }

    function resetTimer () {
      clearInterval(timer);
      timer = setInterval(next, 5000);
    }

    if (btnNext) btnNext.addEventListener('click', function () { next(); resetTimer(); });
    if (btnPrev) btnPrev.addEventListener('click', function () { prev(); resetTimer(); });

    var bannerEl = qs('.banner-slider');
    if (bannerEl) {
      bannerEl.addEventListener('mouseenter', function () { clearInterval(timer); });
      bannerEl.addEventListener('mouseleave', resetTimer);
    }

    resetTimer();
  }());

  /* ──────────────────────────────────────────────────────────────
     6. SCROLL ANIMATIONS (IntersectionObserver)
  ────────────────────────────────────────────────────────────── */
  (function initScrollAnim () {
    var els = qsa('.fade-up, .fade-left, .fade-right, .fade-in, .scale-in');
    if (!('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    els.forEach(function (el) { io.observe(el); });
  }());

  /* ──────────────────────────────────────────────────────────────
     7. BACK TO TOP
  ────────────────────────────────────────────────────────────── */
  (function initBackToTop () {
    var btn     = qs('#backToTop');
    var floatCta= qs('#floatCta');
    if (!btn) return;

    function onScroll () {
      var show = window.pageYOffset > 400;
      btn.classList.toggle('visible', show);
      if (floatCta) floatCta.classList.toggle('visible', show);
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }());

  /* ──────────────────────────────────────────────────────────────
     8. COUNTER ANIMATION
  ────────────────────────────────────────────────────────────── */
  (function initCounters () {
    var els = qsa('[data-count]');
    if (!els.length) return;

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el     = entry.target;
        var target = parseInt(el.getAttribute('data-count'), 10);
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1600;
        var step     = target / (duration / 16);
        var current  = 0;
        el.classList.add('counting');
        var raf = setInterval(function () {
          current += step;
          if (current >= target) {
            current = target;
            clearInterval(raf);
          }
          el.textContent = Math.floor(current) + suffix;
        }, 16);
        io.unobserve(el);
      });
    }, { threshold: 0.5 });

    els.forEach(function (el) { io.observe(el); });
  }());

  /* ──────────────────────────────────────────────────────────────
     9. CONTACT FORM
  ────────────────────────────────────────────────────────────── */
  var contactForm = qs('#contactForm');
  var submitBtn   = qs('#submitBtn');

  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!submitBtn) return;
      submitBtn.textContent = 'Sending…';
      submitBtn.disabled    = true;
      setTimeout(function () {
        submitBtn.textContent = '✅  Message sent! We\'ll be in touch soon.';
        submitBtn.classList.add('success');
        setTimeout(function () {
          submitBtn.textContent = 'Send Enquiry →';
          submitBtn.classList.remove('success');
          submitBtn.disabled = false;
          contactForm.reset();
        }, 4000);
      }, 1200);
    });
  }

}());