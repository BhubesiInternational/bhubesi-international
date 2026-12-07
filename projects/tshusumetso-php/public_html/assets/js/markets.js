// Markets page: fills the indicator tables and the headline list from /markets-data.php (cached on the server).
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };
  var num = function (v, dp) { return Number(v).toLocaleString('en-ZA', { minimumFractionDigits: dp, maximumFractionDigits: dp }); };
  var when = function (ts) {
    if (!ts) return '';
    return new Date(ts * 1000).toLocaleString('en-ZA', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', timeZone: 'Africa/Johannesburg' });
  };

  function fx(d) {
    var body = $('mk-fx').tBodies[0];
    if (!d || !d.items || !d.items.length) { body.innerHTML = '<tr><td colspan="4" class="muted">Exchange rates are not available right now.</td></tr>'; return; }
    body.innerHTML = d.items.map(function (i) {
      var ch = i.prev ? (i.value - i.prev) / i.prev * 100 : null;
      var cls = ch == null ? '' : ch > 0 ? 'up' : ch < 0 ? 'down' : '';
      var chTxt = ch == null ? '–' : (ch > 0 ? '+' : '') + num(ch, 2) + '%';
      return '<tr><td>Rand per ' + esc(i.name) + ' <span class="muted">(' + esc(i.code) + '/ZAR)</span></td><td>R ' + num(i.value, 4) + '</td><td>' +
        (i.prev ? 'R ' + num(i.prev, 4) : '–') + '</td><td class="' + cls + '">' + chTxt + '</td></tr>';
    }).join('');
  }

  function metals(d) {
    var body = $('mk-metals').tBodies[0];
    if (!d || !d.items || !d.items.length) { body.innerHTML = '<tr><td colspan="3" class="muted">Metal prices are not available right now.</td></tr>'; return; }
    body.innerHTML = d.items.map(function (i) {
      return '<tr><td>' + esc(i.name) + '</td><td>$ ' + num(i.usd, 2) + '</td><td>' + (i.zar ? 'R ' + num(i.zar, 2) : '–') + '</td></tr>';
    }).join('');
  }

  function news(list) {
    var ul = $('mk-news');
    if (!list || !list.length) { ul.innerHTML = '<li class="empty">No headlines are available right now.</li>'; return; }
    ul.innerHTML = list.slice(0, 20).map(function (h) {
      return '<li><a href="' + esc(h.url) + '" target="_blank" rel="noopener noreferrer">' + esc(h.title) + '</a><span class="meta">' + esc(h.source) + (h.ts ? ' · ' + when(h.ts) : '') + '</span></li>';
    }).join('');
  }

  fetch('/markets-data.php', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
    .then(function (d) {
      fx(d.fx); metals(d.metals); news(d.headlines);
      var date = d.fx && d.fx.date ? new Date(d.fx.date + 'T12:00:00').toLocaleDateString('en-ZA', { day: 'numeric', month: 'long', year: 'numeric' }) : '';
      $('mk-status').textContent = (date ? 'Reference rates for ' + date + '. ' : '') + 'Updated ' + when(d.refreshed) + ' SAST.';
    })
    .catch(function () {
      fx(null); metals(null); news(null);
      $('mk-status').textContent = 'Figures could not be loaded. Please try again later.';
    });
})();
