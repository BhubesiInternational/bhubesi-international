// Subtle motion shared by every website page: sections fade in as they scroll into view, the header gains a shadow
// once the page scrolls, and helpers for the live feeds (a slow ticker, numbers that count up, "updated 2 minutes ago").
// Everything stays still for visitors who ask their device for reduced motion, and all content shows without JavaScript.
(function () {
  'use strict';
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var root = document.documentElement;

  /* Header shadow once the page has scrolled. */
  var mast = document.querySelector('.masthead');
  if (mast) {
    var onScroll = function () { mast.classList.toggle('scrolled', window.scrollY > 8); };
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }

  /* Fade-in on scroll. Siblings arrive one after another, a fraction of a second apart. */
  var SEL = '.sec-head, .hero-copy, .hero-figure, .cards > *, .split > *, .x-steps > li, .people > *, .pt-copy, .pt-facts, ' +
    '.x-qa, .contact > *, .sv-core > *, .sv-adv > *, .esg-svc > *, .sv-detail, .sv-band, .bio, .gallery > *, .facts, ' +
    '.x-chips, .x-reach > *, .mk-table-wrap, .mk-sources, .news-layout > *, .statement-copy, .africa-map';
  function reveal(scope) {
    if (reduce || !('IntersectionObserver' in window)) return;
    var els = [].slice.call((scope || document).querySelectorAll(SEL)).filter(function (el) { return !el.classList.contains('rv'); });
    if (!els.length) return;
    root.classList.add('motion');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    els.forEach(function (el) {
      var i = 0, s = el; while ((s = s.previousElementSibling) && i < 6) i++;
      el.style.transitionDelay = (i * 70) + 'ms';
      el.classList.add('rv'); io.observe(el);
    });
    // Safety net for fast scrolling: anything already above the bottom of the screen is shown.
    var queued = false;
    var sweep = function () {
      queued = false;
      document.querySelectorAll('.rv:not(.in)').forEach(function (el) {
        if (el.getBoundingClientRect().top < innerHeight) { el.classList.add('in'); io.unobserve(el); }
      });
    };
    addEventListener('scroll', function () { if (!queued) { queued = true; setTimeout(sweep, 250); } }, { passive: true });
    addEventListener('load', sweep);
  }
  reveal();

  /* A slow, continuous ticker. Pauses on hover or keyboard focus, and when the tab is hidden. */
  function ticker(el, html) {
    var track = el.querySelector('.ticker-track');
    if (!track || !html) return;
    track.innerHTML = '<div class="ticker-run">' + html + '</div>' + (reduce ? '' : '<div class="ticker-run" aria-hidden="true">' + html + '</div>');
    el.hidden = false;
    if (reduce) { el.classList.add('still'); return; }
    var w = track.firstChild.getBoundingClientRect().width;
    track.style.animationDuration = Math.max(30, w / 38) + 's';   // about 38 pixels a second
    track.querySelectorAll('[aria-hidden] a').forEach(function (a) { a.tabIndex = -1; });
  }
  document.addEventListener('visibilitychange', function () { root.classList.toggle('tab-hidden', document.hidden); });

  /* Count a number up from zero (or from its previous value) over a moment. */
  function countTo(el, to, format, from) {
    if (reduce || !window.requestAnimationFrame) { el.textContent = format(to); return; }
    var start = null, a = from == null ? to * 0.96 : from, dur = 900;
    function step(t) {
      if (start === null) start = t;
      var p = Math.min(1, (t - start) / dur), k = 1 - Math.pow(1 - p, 3);
      el.textContent = format(a + (to - a) * k);
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  /* Briefly highlight something that has just changed. */
  function flash(el) {
    if (reduce) return;
    el.classList.remove('flash'); void el.offsetWidth; el.classList.add('flash');
  }

  /* "Updated just now" / "Updated 3 minutes ago", kept current. */
  function ago(el, unix) {
    var tick = function () {
      var m = Math.floor((Date.now() / 1000 - unix) / 60);
      el.textContent = m < 1 ? 'just now' : m === 1 ? '1 minute ago' : m < 60 ? m + ' minutes ago' : Math.floor(m / 60) + ' h ago';
    };
    tick(); clearInterval(el._ago); el._ago = setInterval(tick, 30000);
  }

  window.TshMotion = { reduce: reduce, reveal: reveal, ticker: ticker, countTo: countTo, flash: flash, ago: ago };
})();
