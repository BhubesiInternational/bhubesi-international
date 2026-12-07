// Home and contact pages: sends the enquiry form without leaving the page and shows the answer.
// Without JavaScript the form posts normally to /contact.php and the page reloads with the result.
(function () {
  'use strict';
  var f = document.getElementById('enquiry');
  if (f && window.fetch) {
    var st = document.getElementById('status'), btn = f.querySelector('button[type=submit]');
    var say = function (t, err) { st.textContent = t; st.className = 'status' + (err ? ' err' : ''); };
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!f.reportValidity()) return;
      var old = btn.textContent; btn.disabled = true; btn.textContent = 'Sending…';
      fetch(f.action, { method: 'POST', body: new FormData(f), headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok && j.ok, j: j }; }); })
        .then(function (x) {
          if (x.ok) { say(x.j.message || 'Thank you. We will be in touch shortly.'); f.reset(); }
          else say((x.j && x.j.message) || 'Sorry, something went wrong. Please email info@tshusumetso.com.', true);
        })
        .catch(function () { say('Network error. Please email info@tshusumetso.com.', true); })
        .then(function () { btn.disabled = false; btn.textContent = old; });
    });
  }
})();

// Home page: a quiet map of Africa. Fine lines leave Johannesburg for one city at a time, and the city brightens
// as each line arrives. Pauses when off screen or in a hidden tab; drawn still for reduced motion.
(function () {
  'use strict';
  var cv = document.getElementById('africa-map');
  if (!cv || !cv.getContext) return;
  var reduce = window.TshMotion ? TshMotion.reduce : false;
  var AFR = [[-5.9,35.8],[-2,35.2],[3,36.8],[10.2,37.3],[11,33.5],[15,32.3],[19,30.3],[20.1,32.2],[23,32.6],[25,31.6],[29,30.9],[32.3,31.3],[32.6,30],[35.5,24],[37.3,19],[38.5,18],[39.5,15.5],[43.1,12.7],[43.3,11.5],[51.2,11.8],[49,6],[47.5,3],[43.5,-0.8],[41.5,-2],[39.5,-5],[39,-8],[40.5,-11],[40.5,-15],[36,-19],[35,-22],[35.5,-24],[33,-25.8],[32.8,-28.5],[30,-31],[27,-33.5],[22,-34],[19,-34.8],[18.4,-34],[18,-31],[15.2,-27],[14.5,-22],[12,-18],[11.8,-15],[13.5,-12],[12.3,-6],[9.4,-1],[9.5,3.5],[8.5,4.6],[6,4.3],[4.5,6.3],[1.5,6.2],[-2,4.8],[-4,5.2],[-7.5,4.4],[-11,6.8],[-13.2,8.5],[-15,11],[-16.8,12.5],[-17.5,14.7],[-16.5,19],[-17,21],[-15.9,23.7],[-13,27.7],[-9.8,29.5],[-9.7,31],[-8.5,33.5],[-6.8,34]];
  var MAD = [[49.3,-12],[50.4,-15.5],[47.5,-24.8],[45,-25.5],[43.3,-22],[44.4,-16.2],[47,-15]];
  var LON0 = -19, LON1 = 53, LAT0 = -36, LAT1 = 38;
  var inside = function (poly, x, y) {
    var c = false;
    for (var i = 0, j = poly.length - 1; i < poly.length; j = i++) {
      var a = poly[i], b = poly[j];
      if ((a[1] > y) !== (b[1] > y) && x < (b[0] - a[0]) * (y - a[1]) / (b[1] - a[1]) + a[0]) c = !c;
    }
    return c;
  };
  var land = [];
  for (var row = 0, lat = LAT1 - 1; lat > LAT0; lat -= 1.6, row++)
    for (var lon = LON0 + (row % 2 ? 0.85 : 0); lon < LON1; lon += 1.7)
      if (inside(AFR, lon, lat) || inside(MAD, lon, lat)) land.push([lon, lat]);
  var HUB = [28.05, -26.2];
  var CITIES = [[-7.6, 33.6], [-17.4, 14.7], [-0.2, 5.6], [3.4, 6.5], [31.2, 30], [38.7, 9], [36.8, -1.3], [39.3, -6.8], [15.3, -4.3], [13.2, -8.8], [28.3, -15.4], [32.6, -25.9]];
  var ctx = cv.getContext('2d'), W = 0, H = 0, S = 1, ox = 0, oy = 0, visible = true, raf = 0, last = 0;
  var links = [], next = 0.6, lastCity = -1, glow = CITIES.map(function () { return 0; });
  var P = function (p) { return [ox + (p[0] - LON0) * S, oy + (LAT1 - p[1]) * S]; };

  function size() {
    var r = cv.getBoundingClientRect(), d = Math.min(2, window.devicePixelRatio || 1);
    W = r.width; H = r.height; cv.width = Math.round(W * d); cv.height = Math.round(H * d);
    ctx.setTransform(d, 0, 0, d, 0, 0);
    S = Math.min(W / (LON1 - LON0), H / (LAT1 - LAT0)); ox = (W - (LON1 - LON0) * S) / 2; oy = (H - (LAT1 - LAT0) * S) / 2;
    draw(0);
  }
  function curve(a, b) {
    var mx = (a[0] + b[0]) / 2, my = (a[1] + b[1]) / 2, dx = b[0] - a[0], dy = b[1] - a[1];
    return [mx - dy * 0.18, my + dx * 0.18];
  }
  function point(a, c, b, t) {
    var u = 1 - t;
    return [u * u * a[0] + 2 * u * t * c[0] + t * t * b[0], u * u * a[1] + 2 * u * t * c[1] + t * t * b[1]];
  }
  function draw(dt) {
    ctx.clearRect(0, 0, W, H);
    var r = Math.max(1, S * 0.3);
    ctx.fillStyle = 'rgba(255,255,255,.13)';
    land.forEach(function (p) { var q = P(p); ctx.beginPath(); ctx.arc(q[0], q[1], r, 0, 6.283); ctx.fill(); });
    var h = P(HUB);
    links.forEach(function (l) {
      l.t += dt / 1.8; if (l.t >= 1 && !l.done) { l.done = true; glow[l.i] = 1; }
      if (l.t > 1) l.fade -= dt / 1.6;
      var b = P(CITIES[l.i]), c = curve(h, b), end = Math.min(1, l.t), steps = 28;
      ctx.strokeStyle = 'rgba(217,190,133,' + (0.55 * Math.max(0, l.fade)) + ')'; ctx.lineWidth = 1.2;
      ctx.beginPath(); ctx.moveTo(h[0], h[1]);
      for (var k = 1; k <= steps * end; k++) { var q = point(h, c, b, k / steps); ctx.lineTo(q[0], q[1]); }
      ctx.stroke();
      if (l.t < 1) { var m = point(h, c, b, end); ctx.fillStyle = '#E6CF9C'; ctx.beginPath(); ctx.arc(m[0], m[1], r * 1.4, 0, 6.283); ctx.fill(); }
    });
    links = links.filter(function (l) { return l.fade > 0; });
    CITIES.forEach(function (p, i) {
      var q = P(p); glow[i] = Math.max(0, glow[i] - dt / 2.4);
      if (glow[i] > 0) { ctx.strokeStyle = 'rgba(217,190,133,' + (glow[i] * 0.6) + ')'; ctx.beginPath(); ctx.arc(q[0], q[1], r * (2 + (1 - glow[i]) * 4), 0, 6.283); ctx.stroke(); }
      ctx.fillStyle = 'rgba(255,255,255,' + (0.45 + glow[i] * 0.5) + ')'; ctx.beginPath(); ctx.arc(q[0], q[1], r * 1.2, 0, 6.283); ctx.fill();
    });
    ctx.fillStyle = '#D9BE85'; ctx.beginPath(); ctx.arc(h[0], h[1], r * 2, 0, 6.283); ctx.fill();
  }
  function frame(t) {
    raf = 0;
    var dt = last ? Math.min(0.1, (t - last) / 1000) : 0; last = t;
    next -= dt;
    if (next <= 0 && links.length < 2) {
      var i; do { i = Math.floor(Math.random() * CITIES.length); } while (i === lastCity);
      lastCity = i; links.push({ i: i, t: 0, fade: 1, done: false }); next = 2.4;
    }
    draw(dt);
    if (visible && !document.hidden) raf = requestAnimationFrame(frame);
  }
  function play() { if (!raf && !reduce && visible && !document.hidden) { last = 0; raf = requestAnimationFrame(frame); } }

  size();
  if (window.ResizeObserver) new ResizeObserver(size).observe(cv); else addEventListener('resize', size);
  if (reduce) {   // still image: every link drawn faintly
    links = CITIES.map(function (_, i) { return { i: i, t: 1, fade: 0.5, done: true }; }); draw(0); return;
  }
  if ('IntersectionObserver' in window) new IntersectionObserver(function (e) { visible = e[0].isIntersecting; play(); }).observe(cv);
  document.addEventListener('visibilitychange', play);
  play();
})();

// Home page: a slim live strip of market indicators under the hero, from /markets-data.php.
(function () {
  'use strict';
  var el = document.getElementById('home-ticker');
  if (!el || !window.fetch || !window.TshMotion) return;
  var n = function (v, dp) { return Number(v).toLocaleString('en-ZA', { minimumFractionDigits: dp, maximumFractionDigits: dp }); };
  fetch('/markets-data.php', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
    .then(function (d) {
      var items = [];
      ((d.fx && d.fx.items) || []).forEach(function (i) {
        var ch = i.prev ? (i.value - i.prev) / i.prev * 100 : 0;
        items.push('<span class="tk"><b>' + i.code + '/ZAR</b> R ' + n(i.value, 4) + ' <i class="' + (ch > 0 ? 'up' : ch < 0 ? 'down' : '') + '">' + (ch > 0 ? '▲ ' : ch < 0 ? '▼ ' : '') + n(Math.abs(ch), 2) + '%</i></span>');
      });
      ((d.metals && d.metals.items) || []).forEach(function (i) {
        items.push('<span class="tk"><b>' + i.name + '</b> $ ' + n(i.usd, 2) + (i.zar ? ' · R ' + n(i.zar, 0) : '') + '</span>');
      });
      if (items.length) TshMotion.ticker(el, items.join(''));
    })
    .catch(function () { /* the strip simply stays hidden */ });
})();
