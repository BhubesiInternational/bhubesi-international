/* eslint-disable */
// Original tshusumetso.com script (esg.js), kept as written and run inside a tracked scope (see ./scope.js) so
// React can stop it on unmount. Changes: wrapped as mount(__S); listeners go through __S.on; observers, timers and
// animation frames are the scope's; data comes from /api/feeds/*.json instead of the old PHP endpoints.
export default function mount(__S) {
  const { requestAnimationFrame, cancelAnimationFrame, setTimeout, clearTimeout, setInterval, clearInterval } = __S;

  'use strict';
  var y = document.getElementById('yr'); if (y) y.textContent = new Date().getFullYear();
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(id) { return document.getElementById(id); }
  function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; }

  /* ---------- scroll reveal ---------- */
  var rev = document.querySelectorAll('.mk-reveal');
  if (reduce || !('IntersectionObserver' in window)) { rev.forEach(function (e) { e.classList.add('in'); }); }
  else {
    var io = new __S.IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
    rev.forEach(function (e) { io.observe(e); });
    // Fast scrolling can skip an element; reveal anything already above the bottom of the screen.
    var sweep = function () { rev.forEach(function (e) { if (!e.classList.contains('in') && e.getBoundingClientRect().top < innerHeight) { e.classList.add('in'); io.unobserve(e); } }); };
    __S.on(window, 'scroll', sweep, { passive: true }); __S.on(window, 'load', sweep);
  }

  var feedEl = $('em-feed'); if (!feedEl) return;
  var LENS_NAMES = { regulation: 'Regulation', finance: 'Finance', climate: 'Climate and energy', nature: 'Nature', social: 'Social', africa: 'Africa' };
  var state = { data: null, lens: 'all', country: null, seen: null, first: true };

  /* ---------- clock ---------- */
  var clock = $('em-clock');
  function tickClock() {
    try { clock.textContent = 'SAST ' + new Date().toLocaleTimeString('en-ZA', { timeZone: 'Africa/Johannesburg', hour12: false }); } catch (e) { clock.textContent = ''; }
  }
  tickClock(); setInterval(tickClock, 1000);

  function ago(sec) {
    var s = Math.max(0, Math.round(Date.now() / 1000 - sec));
    if (s < 60) return 'just now';
    if (s < 3600) return Math.round(s / 60) + 'm ago';
    if (s < 86400) return Math.round(s / 3600) + 'h ago';
    return Math.round(s / 86400) + 'd ago';
  }
  function levelRank(l) { return l === 'critical' ? 0 : l === 'high' ? 1 : 2; }

  /* ---------- lens tabs ---------- */
  var tabs = document.querySelectorAll('.em-lenses [data-lens]');
  tabs.forEach(function (b) {
    __S.on(b, 'click', function () { state.lens = b.getAttribute('data-lens'); state.country = null; paint(); });
  });

  function filtered() {
    var items = (state.data && state.data.items) || [];
    return items.filter(function (i) {
      if (state.lens !== 'all' && i.lenses.indexOf(state.lens) < 0) return false;
      if (state.country && i.countries.indexOf(state.country) < 0) return false;
      return true;
    });
  }

  function itemNode(i, compact) {
    var li = el('li', 'em-item lv-' + i.level);
    if (state.seen && !state.seen[i.url]) li.classList.add('em-new');
    var a = el('a', 'em-title', i.title); a.href = i.url; a.target = '_blank'; a.rel = 'noopener noreferrer';
    var meta = el('div', 'em-imeta');
    var lv = el('span', 'em-lv', i.level === 'critical' ? 'Critical' : i.level === 'high' ? 'High' : 'Watch');
    meta.appendChild(lv);
    meta.appendChild(el('span', 'em-src', i.source));
    var t = el('time', 'em-ago', ago(i.ts)); t.setAttribute('data-ts', i.ts); t.dateTime = new Date(i.ts * 1000).toISOString(); meta.appendChild(t);
    if (!compact) {
      i.lenses.forEach(function (l) { if (LENS_NAMES[l]) meta.appendChild(el('span', 'em-tag', LENS_NAMES[l])); });
      i.countries.forEach(function (c) { meta.appendChild(el('span', 'em-tag em-geo', c)); });
    }
    li.appendChild(a); li.appendChild(meta);
    return li;
  }

  function bars(ul, rows, total) {
    ul.textContent = '';
    var max = Math.max(1, total || Math.max.apply(null, rows.map(function (r) { return r[1]; }).concat([1])));
    rows.forEach(function (r, k) {
      var li = el('li'); var top = el('div', 'em-brow');
      top.appendChild(el('span', null, r[0])); top.appendChild(el('b', null, String(r[1])));
      var bar = el('i', 'em-meter'); var fill = el('span'); fill.style.setProperty('--w', (r[1] / max * 100).toFixed(1) + '%'); fill.style.setProperty('--d', (k * 70) + 'ms');
      bar.appendChild(fill); li.appendChild(top); li.appendChild(bar); ul.appendChild(li);
    });
  }

  function paint() {
    var d = state.data || { items: [], map: [], frameworks: {}, lenses: {} };
    tabs.forEach(function (b) {
      var k = b.getAttribute('data-lens'); b.setAttribute('aria-selected', String(k === state.lens));
      var c = b.querySelector('[data-count]'); if (c) c.textContent = k === 'all' ? d.items.length : (d.lenses[k] || 0);
    });
    var list = filtered();

    // feed
    feedEl.textContent = '';
    if (!list.length) feedEl.appendChild(el('li', 'em-empty', d.items.length ? 'No stories match this filter right now.' : 'No stories available right now. Please check back shortly.'));
    list.forEach(function (i) { feedEl.appendChild(itemNode(i, false)); });
    var f = $('em-filter'); f.textContent = '';
    var lbl = (state.lens === 'all' ? 'All themes' : LENS_NAMES[state.lens]) + (state.country ? ' · ' + state.country : '') + ' · ' + list.length;
    f.appendChild(el('span', null, lbl));
    if (state.country) { var x = el('button', 'em-clear', 'Clear'); x.type = 'button'; __S.on(x, 'click', function () { state.country = null; paint(); }); f.appendChild(x); }

    // top signals
    var sig = list.slice().sort(function (a, b) { return levelRank(a.level) - levelRank(b.level) || b.ts - a.ts; }).slice(0, 7);
    var sEl = $('em-signals'); sEl.textContent = '';
    if (!sig.length) sEl.appendChild(el('li', 'em-empty', 'No signals for this filter.'));
    sig.forEach(function (i) { sEl.appendChild(itemNode(i, true)); });

    // framework watch + theme mix
    var fw = Object.keys(d.frameworks || {}).map(function (k) { return [k, d.frameworks[k]]; }).sort(function (a, b) { return b[1] - a[1]; });
    bars($('em-fw'), fw);
    var mix = Object.keys(LENS_NAMES).map(function (k) { return [LENS_NAMES[k], d.lenses[k] || 0]; }).sort(function (a, b) { return b[1] - a[1]; });
    bars($('em-mix'), mix, d.items.length);

    // ticker
    var tr = $('em-track'); tr.textContent = ''; tr.closest('.em-ticker').hidden = !d.items.length;
    var tk = d.items.slice().sort(function (a, b) { return levelRank(a.level) - levelRank(b.level) || b.ts - a.ts; }).slice(0, 10);
    if (tk.length) {
      var g = el('div', 'em-group');
      tk.forEach(function (i) { var s = el('span', 'em-tk lv-' + i.level); s.appendChild(el('i')); s.appendChild(el('b', null, i.source)); s.appendChild(el('span', null, i.title)); g.appendChild(s); });
      tr.appendChild(g); tr.appendChild(g.cloneNode(true));
      tr.style.setProperty('--dur', Math.max(40, tk.length * 9) + 's');
    }

    // country chips
    var cEl = $('em-countries'); cEl.textContent = '';
    (d.map || []).slice().sort(function (a, b) { return b.count - a.count; }).forEach(function (c) {
      var b = el('button', 'em-chip' + (state.country === c.name ? ' on' : '')); b.type = 'button';
      b.setAttribute('aria-pressed', String(state.country === c.name));
      b.appendChild(document.createTextNode(c.name + ' ')); b.appendChild(el('b', null, String(c.count)));
      __S.on(b, 'click', function () { state.country = state.country === c.name ? null : c.name; if (state.country) state.lens = 'all'; paint(); });
      cEl.appendChild(b);
    });
    if (!(d.map || []).length) cEl.appendChild(el('span', 'em-hint', 'No African countries named in the current window.'));
    map.setPoints(d.map || [], state.country);

    // meta line
    var m = $('em-meta');
    m.textContent = d.refreshed ? d.items.length + ' stories from ' + d.sources + ' sources · updated ' + ago(d.refreshed) : (state.failed ? 'Sources are not reachable just now. Retrying automatically.' : 'Connecting to sources…');
    m.classList.toggle('warn', !!state.failed && !d.refreshed);
  }

  /* ---------- markets panel (re-uses the Markets page data) ---------- */
  function loadMarkets() {
    fetch('/api/feeds/markets.json', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw 0; return r.json(); })
      .then(function (d) {
        var ul = $('em-mkt'); ul.textContent = '';
        var rows = [];
        if (d.fx && d.fx.items) d.fx.items.forEach(function (i) {
          var dl = i.prev ? (i.value - i.prev) / i.prev * 100 : null;
          rows.push([i.code + '/ZAR', 'R ' + Number(i.value).toLocaleString('en-ZA', { minimumFractionDigits: 2, maximumFractionDigits: 2 }), dl]);
        });
        if (d.metals && d.metals.items) d.metals.items.forEach(function (m) {
          rows.push([m.name, m.zar ? 'R ' + Math.round(m.zar).toLocaleString('en-ZA') : 'US$ ' + m.usd, null]);
        });
        if (!rows.length) { ul.appendChild(el('li', 'em-empty', 'Market data is not available right now.')); return; }
        rows.forEach(function (r) {
          var li = el('li'); li.appendChild(el('span', null, r[0])); li.appendChild(el('b', null, r[1]));
          if (r[2] !== null && isFinite(r[2])) { li.appendChild(el('em', r[2] >= 0 ? 'up' : 'down', (r[2] >= 0 ? '▲ ' : '▼ ') + Math.abs(r[2]).toFixed(2) + '%')); }
          ul.appendChild(li);
        });
      })
      .catch(function () { var ul = $('em-mkt'); ul.textContent = ''; ul.appendChild(el('li', 'em-empty', 'Market data is not available right now.')); });
  }

  /* ---------- ESG data ---------- */
  function load() {
    fetch('/api/feeds/esg.json', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw 0; return r.json(); })
      .then(function (d) {
        var prev = state.data;
        if (prev && prev.items) { state.seen = {}; prev.items.forEach(function (i) { state.seen[i.url] = 1; }); }
        state.failed = false; state.data = d; paint();
      })
      .catch(function () { state.failed = true; paint(); });
  }

  /* ---------- Africa dot map ---------- */
  var map = (function () {
    var cv = $('em-canvas'), tip = $('em-tip');
    var api = { setPoints: function () {} };
    if (!cv || !cv.getContext) return api;
    var cx = cv.getContext('2d');
    var AFR = [[-5.9,35.8],[-2,35.2],[3,36.8],[10.2,37.3],[11,33.5],[15,32.3],[19,30.3],[20.1,32.2],[23,32.6],[25,31.6],[29,30.9],[32.3,31.3],[32.6,30],[35.5,24],[37.3,19],[38.5,18],[39.5,15.5],[43.1,12.7],[43.3,11.5],[51.2,11.8],[49,6],[47.5,3],[43.5,-0.8],[41.5,-2],[39.5,-5],[39,-8],[40.5,-11],[40.5,-15],[36,-19],[35,-22],[35.5,-24],[33,-25.8],[32.8,-28.5],[30,-31],[27,-33.5],[22,-34],[19,-34.8],[18.4,-34],[18,-31],[15.2,-27],[14.5,-22],[12,-18],[11.8,-15],[13.5,-12],[12.3,-6],[9.4,-1],[9.5,3.5],[8.5,4.6],[6,4.3],[4.5,6.3],[1.5,6.2],[-2,4.8],[-4,5.2],[-7.5,4.4],[-11,6.8],[-13.2,8.5],[-15,11],[-16.8,12.5],[-17.5,14.7],[-16.5,19],[-17,21],[-15.9,23.7],[-13,27.7],[-9.8,29.5],[-9.7,31],[-8.5,33.5],[-6.8,34]];
    var MAD = [[49.3,-12],[50.4,-15.5],[47.5,-24.8],[45,-25.5],[43.3,-22],[44.4,-16.2],[47,-15]];
    var LON0 = -19, LON1 = 53, LAT0 = -36, LAT1 = 38;
    function inside(poly, x, yy) { var c = false; for (var i = 0, j = poly.length - 1; i < poly.length; j = i++) { var a = poly[i], b = poly[j]; if ((a[1] > yy) !== (b[1] > yy) && x < (b[0] - a[0]) * (yy - a[1]) / (b[1] - a[1]) + a[0]) c = !c; } return c; }
    var dots = [];
    for (var row = 0, lat = LAT1 - 1; lat > LAT0; lat -= 1.25, row++) {
      for (var lon = LON0 + (row % 2 ? .65 : 0); lon < LON1; lon += 1.3) { if (inside(AFR, lon, lat) || inside(MAD, lon, lat)) dots.push({ lon: lon, lat: lat, ph: Math.random() * 6.28 }); }
    }
    var W = 0, H = 0, dpr = Math.min(2, window.devicePixelRatio || 1), s = 1, ox = 0, oy = 0, pts = [], sel = null, hover = null, raf = 0, vis = true, sweep = 0;
    function proj(lon, lat) { return [ox + (lon - LON0) * s, oy + (LAT1 - lat) * s]; }
    function size() {
      var r = cv.getBoundingClientRect(); W = r.width; H = r.height; if (!W || !H) return;
      cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr); cx.setTransform(dpr, 0, 0, dpr, 0, 0);
      s = Math.min(W / (LON1 - LON0), H / (LAT1 - LAT0)) * .94; ox = (W - (LON1 - LON0) * s) / 2; oy = (H - (LAT1 - LAT0) * s) / 2;
      draw(performance.now());
    }
    function draw(t) {
      cx.clearRect(0, 0, W, H);
      var sy = oy + ((t / 40) % ((LAT1 - LAT0) * s + 80)) - 40;
      var r0 = Math.max(1.1, s * .32);
      for (var i = 0; i < dots.length; i++) {
        var d = dots[i], p = proj(d.lon, d.lat), near = reduce ? 0 : Math.max(0, 1 - Math.abs(p[1] - sy) / 28);
        cx.fillStyle = 'rgba(101,164,157,' + (.28 + near * .5 + (reduce ? 0 : Math.sin(t / 900 + d.ph) * .06)).toFixed(3) + ')';
        cx.beginPath(); cx.arc(p[0], p[1], r0, 0, 6.283); cx.fill();
      }
      var max = 1; pts.forEach(function (q) { if (q.count > max) max = q.count; });
      pts.forEach(function (q) {
        var p = proj(q.lon, q.lat), k = q.count / max, on = sel === q.name || hover === q.name, dim = sel && sel !== q.name;
        var base = 4 + k * 7, col = q.count >= 3 ? '255,138,128' : q.count === 2 ? '242,193,78' : '91,224,198';
        if (!reduce) {
          for (var j = 0; j < 2; j++) {
            var ph = ((t / 1600) + j * .5 + q.lon * .01) % 1;
            cx.strokeStyle = 'rgba(' + col + ',' + ((1 - ph) * (dim ? .15 : .7)).toFixed(3) + ')'; cx.lineWidth = 1.5;
            cx.beginPath(); cx.arc(p[0], p[1], base + ph * (14 + k * 14), 0, 6.283); cx.stroke();
          }
        }
        cx.fillStyle = 'rgba(' + col + ',' + (dim ? .35 : 1) + ')'; cx.beginPath(); cx.arc(p[0], p[1], base * (on ? 1.3 : 1), 0, 6.283); cx.fill();
        if (on) { cx.strokeStyle = '#E8F1F5'; cx.lineWidth = 2; cx.beginPath(); cx.arc(p[0], p[1], base * 1.3 + 3, 0, 6.283); cx.stroke(); }
        q.px = p[0]; q.py = p[1]; q.r = base + 8;
      });
    }
    function loop(t) { draw(t); raf = (vis && !document.hidden) ? requestAnimationFrame(loop) : 0; }
    function kick() { if (!raf && !reduce) raf = requestAnimationFrame(loop); }
    function hit(e) { var r = cv.getBoundingClientRect(), x = e.clientX - r.left, yy = e.clientY - r.top, best = null; pts.forEach(function (q) { if (Math.hypot(q.px - x, q.py - yy) < q.r && (!best || q.count > best.count)) best = q; }); return { q: best, x: x, y: yy }; }
    __S.on(cv, 'pointermove', function (e) {
      var h = hit(e); hover = h.q ? h.q.name : null; cv.style.cursor = h.q ? 'pointer' : 'default';
      if (h.q) { tip.hidden = false; tip.textContent = h.q.name + ': ' + h.q.count + (h.q.count === 1 ? ' story' : ' stories'); tip.style.left = h.x + 'px'; tip.style.top = h.y + 'px'; } else tip.hidden = true;
      if (reduce) draw(0);
    });
    __S.on(cv, 'pointerleave', function () { hover = null; tip.hidden = true; if (reduce) draw(0); });
    __S.on(cv, 'click', function (e) { var h = hit(e); if (h.q) { state.country = state.country === h.q.name ? null : h.q.name; if (state.country) state.lens = 'all'; paint(); } });
    if ('ResizeObserver' in window) new __S.ResizeObserver(size).observe(cv); else __S.on(window, 'resize', size);
    if ('IntersectionObserver' in window) new __S.IntersectionObserver(function (es) { vis = es[0].isIntersecting; if (vis) kick(); }).observe(cv);
    __S.on(document, 'visibilitychange', function () { if (!document.hidden) kick(); });
    api.setPoints = function (p, selected) { pts = p.map(function (q) { return { name: q.name, lon: q.lon, lat: q.lat, count: q.count }; }); sel = selected; size(); kick(); };
    size(); kick();
    return api;
  })();

  paint();
  load(); loadMarkets();
  setInterval(function () { if (!document.hidden) load(); }, 3 * 60 * 1000);
  setInterval(function () { if (!document.hidden) loadMarkets(); }, 10 * 60 * 1000);
  setInterval(function () { document.querySelectorAll('.em-ago[data-ts]').forEach(function (t) { t.textContent = ago(+t.getAttribute('data-ts')); }); if (state.data && state.data.refreshed) paintMetaOnly(); }, 30000);
  function paintMetaOnly() { var d = state.data; $('em-meta').textContent = d.items.length + ' stories from ' + d.sources + ' sources · updated ' + ago(d.refreshed); }
}
