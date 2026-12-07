// Markets page: fills the indicator tables, the headline list and the headline ticker from /markets-data.php
// (cached on the server), and checks again every five minutes. Numbers count up, changed figures glow briefly,
// and new headlines slide in at the top.
(function () {
  'use strict';
  var M = window.TshMotion || { countTo: function (el, v, f) { el.textContent = f(v); }, flash: function () {}, ticker: function () {}, ago: function () {}, reveal: function () {} };
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };
  var num = function (v, dp) { return Number(v).toLocaleString('en-ZA', { minimumFractionDigits: dp, maximumFractionDigits: dp }); };
  var when = function (ts) {
    return ts ? new Date(ts * 1000).toLocaleString('en-ZA', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', timeZone: 'Africa/Johannesburg' }) : '';
  };
  var shown = {}, seen = null, first = true;

  // A table cell whose number counts to its new value, and glows if the value changed since the last check.
  function cell(key, value, prefix, dp) {
    return '<td><span data-k="' + key + '" data-v="' + value + '" data-p="' + prefix + '" data-dp="' + dp + '">' + prefix + num(shown[key] == null ? value : shown[key], dp) + '</span></td>';
  }
  function animateCells(scope) {
    scope.querySelectorAll('[data-k]').forEach(function (el) {
      var k = el.dataset.k, v = Number(el.dataset.v), p = el.dataset.p, dp = Number(el.dataset.dp);
      var from = shown[k];
      M.countTo(el, v, function (x) { return p + num(x, dp); }, first ? null : from);
      if (!first && from != null && from !== v) M.flash(el.parentNode);
      shown[k] = v;
    });
  }

  function fx(d) {
    var body = $('mk-fx').tBodies[0];
    if (!d || !d.items || !d.items.length) { body.innerHTML = '<tr><td colspan="4" class="muted">Exchange rates are not available right now.</td></tr>'; return; }
    body.innerHTML = d.items.map(function (i) {
      var ch = i.prev ? (i.value - i.prev) / i.prev * 100 : null;
      var cls = ch == null ? '' : ch > 0 ? 'up' : ch < 0 ? 'down' : '';
      var chTxt = ch == null ? '–' : (ch > 0 ? '▲ +' : ch < 0 ? '▼ ' : '') + num(ch, 2) + '%';
      return '<tr><td>Rand per ' + esc(i.name) + ' <span class="muted">(' + esc(i.code) + '/ZAR)</span></td>' + cell('fx' + i.code, i.value, 'R ', 4) +
        '<td>' + (i.prev ? 'R ' + num(i.prev, 4) : '–') + '</td><td class="' + cls + '">' + chTxt + '</td></tr>';
    }).join('');
    animateCells(body);
  }

  function metals(d) {
    var body = $('mk-metals').tBodies[0];
    if (!d || !d.items || !d.items.length) { body.innerHTML = '<tr><td colspan="3" class="muted">Metal prices are not available right now.</td></tr>'; return; }
    body.innerHTML = d.items.map(function (i) {
      return '<tr><td>' + esc(i.name) + '</td>' + cell('usd' + i.code, i.usd, '$ ', 2) + (i.zar ? cell('zar' + i.code, i.zar, 'R ', 2) : '<td>–</td>') + '</tr>';
    }).join('');
    animateCells(body);
  }

  function news(list) {
    var ul = $('mk-news');
    if (!list || !list.length) { ul.innerHTML = '<li class="empty">No headlines are available right now.</li>'; return; }
    var now = {};
    ul.innerHTML = list.slice(0, 20).map(function (h, i) {
      now[h.url] = 1;
      var fresh = seen && !seen[h.url];
      return '<li class="' + (fresh ? 'is-new' : first ? 'enter' : '') + '" style="--d:' + Math.min(i, 12) * 45 + 'ms"><a href="' + esc(h.url) + '" target="_blank" rel="noopener noreferrer">' + esc(h.title) + '</a><span class="meta">' + esc(h.source) + (h.ts ? ' · ' + when(h.ts) : '') + (fresh ? '<span class="tag">New</span>' : '') + '</span></li>';
    }).join('');
    seen = now;
    M.ticker($('mk-ticker'), list.slice(0, 12).map(function (h) {
      return '<a class="tk" href="' + esc(h.url) + '" target="_blank" rel="noopener noreferrer"><b>' + esc(h.source) + '</b> ' + esc(h.title) + '</a>';
    }).join(''));
  }

  function load() {
    fetch('/markets-data.php', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
      .then(function (d) {
        fx(d.fx); metals(d.metals); news(d.headlines);
        var date = d.fx && d.fx.date ? new Date(d.fx.date + 'T12:00:00').toLocaleDateString('en-ZA', { day: 'numeric', month: 'long', year: 'numeric' }) : '';
        $('mk-status').innerHTML = (date ? 'Reference rates for ' + esc(date) + '. ' : '') + 'Updated <span id="mk-ago"></span>.';
        M.ago($('mk-ago'), d.refreshed);
        first = false;
      })
      .catch(function () {
        if (first) { fx(null); metals(null); news(null); }
        $('mk-status').textContent = first ? 'Figures could not be loaded. Please try again later.' : 'Could not refresh just now; showing the last figures.';
      });
  }
  load();
  setInterval(function () { if (!document.hidden) load(); }, 5 * 60 * 1000);
})();
