/* eslint-disable */
// Original tshusumetso.com script (markets.js), kept as written and run inside a tracked scope (see ./scope.js) so
// React can stop it on unmount. Changes: wrapped as mount(__S); listeners go through __S.on; observers, timers and
// animation frames are the scope's; data comes from /api/feeds/*.json instead of the old PHP endpoints.
export default function mount(__S) {
  const { requestAnimationFrame, cancelAnimationFrame, setTimeout, clearTimeout, setInterval, clearInterval } = __S;

  var y = document.getElementById('yr'); if (y) y.textContent = new Date().getFullYear();

  var tiles = document.getElementById('mk-indicators');
  var news = document.getElementById('mk-news');
  var status = document.getElementById('mk-status');
  var statusText = document.getElementById('mk-statustext');
  var track = document.getElementById('mk-track');
  var spot = document.getElementById('mk-spot');
  if (!tiles || !news || !status) return;

  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var lastVals = {};
  var spotTimer = null;

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;
    return n;
  }
  function num(v, d) {
    return Number(v).toLocaleString('en-ZA', { minimumFractionDigits: d, maximumFractionDigits: d });
  }
  function ago(sec) {
    var s = Math.max(0, Math.round(Date.now() / 1000 - sec));
    if (s < 90) return 'just now';
    if (s < 3600) return Math.round(s / 60) + ' minutes ago';
    if (s < 86400) { var h = Math.round(s / 3600); return h + (h === 1 ? ' hour ago' : ' hours ago'); }
    var d = Math.round(s / 86400); return d + (d === 1 ? ' day ago' : ' days ago');
  }
  function dateOf(sec) {
    return new Date(sec * 1000).toLocaleDateString('en-ZA', { day: 'numeric', month: 'short', year: 'numeric' });
  }
  function delta(now, prev) {
    if (!prev || !isFinite(prev) || prev === 0) return null;
    var p = (now - prev) / prev * 100;
    if (Math.abs(p) < 0.005) return { dir: 'flat', text: '▬ 0.00%', pct: 0 };
    return { dir: p > 0 ? 'up' : 'down', text: (p > 0 ? '▲ +' : '▼ ') + num(p, 2) + '%', pct: p };
  }

  /* ---------- count-up numbers ---------- */
  function countTo(node, from, to, fmt) {
    if (reduce || !isFinite(from)) { node.textContent = fmt(to); return; }
    var t0 = null, dur = 1200;
    function step(t) {
      if (t0 === null) t0 = t;
      var k = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - k, 4);
      node.textContent = fmt(from + (to - from) * e);
      if (k < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  /* ---------- tiles ---------- */
  function tile(key, label, value, fmt, sub, d, i) {
    var t = el('article', 'mk-tile mk-reveal');
    t.style.setProperty('--i', i);
    t.appendChild(el('span', 'mk-lbl', label));
    var v = el('span', 'mk-val', fmt(0));
    t.appendChild(v);
    if (d) t.appendChild(el('span', 'mk-delta ' + d.dir, d.text + ' on previous rate'));
    if (sub) t.appendChild(el('span', 'mk-sub', sub));
    var from = lastVals[key] !== undefined ? lastVals[key] : 0;
    if (lastVals[key] !== undefined && lastVals[key] !== value) { t.classList.add(value > lastVals[key] ? 'flash-up' : 'flash-down'); }
    lastVals[key] = value;
    // glow and tilt that follow the pointer
    __S.on(t, 'pointermove', function (e) {
      var r = t.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, yy = (e.clientY - r.top) / r.height;
      t.style.setProperty('--mx', (x * 100) + '%'); t.style.setProperty('--my', (yy * 100) + '%');
      if (!reduce) t.style.transform = 'perspective(700px) rotateX(' + ((0.5 - yy) * 7) + 'deg) rotateY(' + ((x - 0.5) * 9) + 'deg) translateY(-3px)';
    });
    __S.on(t, 'pointerleave', function () { t.style.transform = ''; });
    t._count = function () { countTo(v, from, value, fmt); };
    return t;
  }

  /* ---------- ticker tape ---------- */
  function buildTicker(parts) {
    if (!track) return;
    track.textContent = '';
    if (!parts.length) { track.parentNode.hidden = true; return; }
    track.parentNode.hidden = false;
    var group = el('div', 'mk-group');
    parts.forEach(function (p) {
      var it = el('span', 'mk-tk');
      it.appendChild(el('b', null, p.label));
      it.appendChild(el('span', null, p.value));
      if (p.delta) it.appendChild(el('em', p.delta.dir, p.delta.text));
      group.appendChild(it);
    });
    track.appendChild(group);
    track.appendChild(group.cloneNode(true));                 // second copy makes the loop seamless
    track.style.setProperty('--dur', Math.max(24, parts.length * 7) + 's');
  }

  /* ---------- spotlight headline rotator ---------- */
  function startSpot(items) {
    if (spotTimer) { clearInterval(spotTimer); spotTimer = null; }
    if (!spot) return;
    spot.textContent = '';
    if (!items.length) { spot.hidden = true; return; }
    spot.hidden = false;
    var idx = 0;
    function show() {
      var r = items[idx];
      spot.textContent = '';
      var tag = el('span', 'mk-spot-tag', 'In focus');
      var a = el('a', 'mk-spot-title', r.title);
      a.href = r.url; a.target = '_blank'; a.rel = 'noopener noreferrer';
      var meta = el('span', 'mk-meta', r.source + ' · ' + dateOf(r.ts));
      var cnt = el('span', 'mk-spot-count', (idx + 1) + ' / ' + items.length);
      var bar = el('i', 'mk-spot-bar');
      var inner = el('div', 'mk-spot-in');
      inner.appendChild(tag); inner.appendChild(a); inner.appendChild(meta);
      spot.appendChild(inner); spot.appendChild(cnt); spot.appendChild(bar);
    }
    show();
    if (items.length > 1 && !reduce) {
      spotTimer = setInterval(function () { idx = (idx + 1) % items.length; show(); }, 6000);
    }
  }

  /* ---------- scroll reveal ---------- */
  var io = ('IntersectionObserver' in window && !reduce) ? new __S.IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); if (e.target._count) { e.target._count(); e.target._count = null; } io.unobserve(e.target); } });
  }, { threshold: 0.15 }) : null;
  function reveal(node) {
    if (io) { io.observe(node); }
    else { node.classList.add('in'); if (node._count) { node._count(); node._count = null; } }
  }

  Array.prototype.forEach.call(document.querySelectorAll('.mk-theme.mk-reveal'), reveal);

  /* ---------- render ---------- */
  function render(d) {
    var any = false, ticker = [], i = 0;
    tiles.textContent = '';
    var made = [];
    if (d.fx && d.fx.items && d.fx.items.length) {
      d.fx.items.forEach(function (it) {
        var dl = delta(it.value, it.prev), name = it.name.replace('US dollar', 'US dollar').toLowerCase().replace('us dollar', 'US dollar');
        var fmt = function (v) { return 'R ' + num(v, 2); };
        made.push(tile('fx' + it.code, 'Rand per ' + name, it.value, fmt, 'Reference rate, ' + d.fx.date, dl, i++));
        ticker.push({ label: 'USD EUR GBP'.indexOf(it.code) > -1 ? it.code + '/ZAR' : it.code, value: fmt(it.value), delta: dl });
      });
      any = true;
    }
    if (d.metals && d.metals.items) {
      d.metals.items.forEach(function (m) {
        var val = m.zar || m.usd;
        var fmt = m.zar ? function (v) { return 'R ' + num(v, 0); } : function (v) { return 'US$ ' + num(v, 2); };
        var sub = (m.zar ? 'US$ ' + num(m.usd, 2) + ' · ' : '') + 'per troy ounce, indicative';
        made.push(tile('m' + m.code, m.name, val, fmt, sub, null, i++));
        ticker.push({ label: m.name.toUpperCase(), value: fmt(val) });
      });
      any = true;
    }
    if (made.length) { made.forEach(function (t) { tiles.appendChild(t); reveal(t); }); }
    else { tiles.appendChild(el('p', 'mk-empty', 'Indicators are not available right now. Please try again shortly, or use the sources below.')); }

    news.textContent = '';
    var h = d.headlines || [];
    if (h.length) {
      h.forEach(function (r, k) {
        var li = el('li', 'mk-item mk-reveal');
        li.style.setProperty('--i', k);
        var a = el('a', null, r.title);
        a.href = r.url; a.target = '_blank'; a.rel = 'noopener noreferrer';
        li.appendChild(a);
        li.appendChild(el('span', 'mk-meta', r.source + ' · ' + dateOf(r.ts)));
        news.appendChild(li); reveal(li);
        if (k < 6) ticker.push({ label: r.source.toUpperCase(), value: r.title });
      });
      any = true;
    } else {
      news.appendChild(el('li', 'mk-empty', 'Headlines are not available right now. Please use the publishers listed below.'));
    }
    startSpot(h.slice(0, 5));
    buildTicker(ticker);

    status.className = 'mk-status' + (any ? '' : ' warn');
    statusText.textContent = any && d.refreshed ? 'Live board · updated ' + ago(d.refreshed) + ' · refreshes by itself' : 'We could not load the latest figures just now. The links below still work.';
  }

  function fail() {
    status.className = 'mk-status warn';
    statusText.textContent = 'We could not load the latest figures just now. The links below still work.';
    tiles.textContent = ''; news.textContent = '';
    tiles.appendChild(el('p', 'mk-empty', 'Indicators are not available right now.'));
    news.appendChild(el('li', 'mk-empty', 'Headlines are not available right now.'));
    startSpot([]); buildTicker([]);
  }

  function load() {
    fetch('/api/feeds/markets.json', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw new Error('bad'); return r.json(); })
      .then(render)
      .catch(fail);
  }
  load();
  setInterval(function () { if (!document.hidden) load(); }, 10 * 60 * 1000);

  /* ---------- animated chart-line background in the hero ---------- */
  var cv = document.getElementById('mk-bg');
  if (cv && cv.getContext) {
    var cx = cv.getContext('2d'), W = 0, H = 0, dpr = Math.min(window.devicePixelRatio || 1, 2), raf = 0, visible = true;
    function size() {
      var r = cv.getBoundingClientRect(); W = r.width; H = r.height;
      cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr); cx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    var lines = [
      { amp: 0.16, f: 1.3, sp: 0.00028, ph: 0, base: 0.62, col: '91,224,198', a: 0.55 },
      { amp: 0.12, f: 2.1, sp: -0.00021, ph: 2, base: 0.70, col: '101,164,157', a: 0.35 },
      { amp: 0.20, f: 0.8, sp: 0.00016, ph: 4, base: 0.55, col: '242,193,78', a: 0.22 }
    ];
    function draw(t) {
      cx.clearRect(0, 0, W, H);
      cx.strokeStyle = 'rgba(101,164,157,.08)'; cx.lineWidth = 1;
      var gx = 56, off = reduce ? 0 : (t * 0.012) % gx;
      for (var x = -off; x < W; x += gx) { cx.beginPath(); cx.moveTo(x, 0); cx.lineTo(x, H); cx.stroke(); }
      for (var yy = H * 0.15; yy < H; yy += 56) { cx.beginPath(); cx.moveTo(0, yy); cx.lineTo(W, yy); cx.stroke(); }
      lines.forEach(function (L) {
        var g = cx.createLinearGradient(0, 0, W, 0);
        g.addColorStop(0, 'rgba(' + L.col + ',0)'); g.addColorStop(0.4, 'rgba(' + L.col + ',' + L.a + ')'); g.addColorStop(1, 'rgba(' + L.col + ',' + (L.a * 0.2) + ')');
        cx.strokeStyle = g; cx.lineWidth = 2; cx.beginPath();
        var lastY = 0;
        for (var x2 = 0; x2 <= W; x2 += 6) {
          var u = x2 / W, p = t * L.sp * 6 + L.ph;
          var yv = H * (L.base - L.amp * (Math.sin(u * 6.28 * L.f + p) * 0.6 + Math.sin(u * 15 + p * 1.7) * 0.25 + Math.sin(u * 31 - p * 2.3) * 0.08) * (0.4 + u * 0.9));
          if (x2 === 0) cx.moveTo(x2, yv); else cx.lineTo(x2, yv);
          lastY = yv;
        }
        cx.stroke();
        cx.fillStyle = 'rgba(' + L.col + ',' + Math.min(1, L.a + 0.3) + ')';       // glowing pulse at the live edge
        cx.beginPath(); cx.arc(W - 2, lastY, 3.5 + (reduce ? 0 : Math.sin(t / 260) * 1.4), 0, 6.283); cx.fill();
      });
    }
    function loop(t) { draw(t); if (visible && !reduce) raf = requestAnimationFrame(loop); }
    size(); draw(0);
    if (!reduce) {
      raf = requestAnimationFrame(loop);
      if ('IntersectionObserver' in window) {
        new __S.IntersectionObserver(function (es) {
          visible = es[0].isIntersecting;
          if (visible) { cancelAnimationFrame(raf); raf = requestAnimationFrame(loop); }
        }).observe(cv);
      }
    }
    __S.on(window, 'resize', function () { size(); draw(performance.now()); });
  }
}
