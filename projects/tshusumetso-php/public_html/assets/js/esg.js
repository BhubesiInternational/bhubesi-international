// ESG advisory page: the headline list with theme filters, framework mentions and a headline ticker, from
// /esg-data.php (cached on the server). Checks again every five minutes; new headlines are marked as they arrive.
(function () {
  'use strict';
  var M = window.TshMotion || { ticker: function () {}, ago: function () {} };
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };
  var LENS = { regulation: 'Regulation', finance: 'Finance', climate: 'Climate and energy', nature: 'Nature', social: 'Social', africa: 'Africa' };
  var PAGE = 15, items = [], lens = 'all', shown = PAGE, seen = null, fresh = {};
  var when = function (ts) {
    return ts ? new Date(ts * 1000).toLocaleDateString('en-ZA', { day: 'numeric', month: 'short', timeZone: 'Africa/Johannesburg' }) : '';
  };

  function render(from) {
    var list = lens === 'all' ? items : items.filter(function (i) { return (i.lenses || []).indexOf(lens) !== -1; });
    var ul = $('esg-news');
    if (!list.length) ul.innerHTML = '<li class="empty">No recent headlines on this theme.</li>';
    else ul.innerHTML = list.slice(0, shown).map(function (i, n) {
      var tags = (i.lenses || []).map(function (k) { return LENS[k]; }).filter(Boolean).join(', ');
      var cls = fresh[i.url] ? 'is-new' : n >= (from || 0) ? 'enter' : '';
      return '<li class="' + cls + '" style="--d:' + Math.min(Math.max(0, n - (from || 0)), 12) * 45 + 'ms"><a href="' + esc(i.url) + '" target="_blank" rel="noopener noreferrer">' + esc(i.title) + '</a><span class="meta">' + esc(i.source) +
        (i.ts ? ' · ' + when(i.ts) : '') + (fresh[i.url] ? '<span class="tag">New</span>' : '') + (tags ? '<span class="tag">' + esc(tags) + '</span>' : '') + '</span></li>';
    }).join('');
    $('esg-more-wrap').hidden = list.length <= shown;
  }

  document.querySelectorAll('#esg-filter button').forEach(function (b) {
    b.addEventListener('click', function () {
      lens = b.dataset.lens; shown = PAGE;
      document.querySelectorAll('#esg-filter button').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      render(0);
    });
  });
  $('esg-more').addEventListener('click', function () { var from = shown; shown += PAGE; render(from); });

  function load() {
    fetch('/esg-data.php', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
      .then(function (d) {
        var first = seen === null, now = {};
        items = d.items || [];
        fresh = {};
        items.forEach(function (i) { now[i.url] = 1; if (!first && !seen[i.url]) fresh[i.url] = 1; });
        seen = now;
        var counts = d.lenses || {};
        document.querySelectorAll('#esg-filter [data-count]').forEach(function (b) {
          var k = b.dataset.count; b.textContent = k === 'all' ? items.length : counts[k] || 0;
        });
        var fw = Object.keys(d.frameworks || {}).map(function (k) { return [k, d.frameworks[k]]; })
          .filter(function (f) { return f[1] > 0; }).sort(function (a, b) { return b[1] - a[1]; });
        var max = fw.length ? fw[0][1] : 1;
        $('esg-fw').tBodies[0].innerHTML = fw.length ? fw.map(function (f) {
          return '<tr><td>' + esc(f[0]) + '<span class="bar" style="--w:' + Math.round(f[1] / max * 100) + '%"></span></td><td>' + f[1] + '</td></tr>';
        }).join('') : '<tr><td colspan="2" class="muted">No framework is named in recent headlines.</td></tr>';
        $('esg-status').innerHTML = items.length ? esc(items.length + ' headlines from ' + (d.sources || 0) + ' publishers in the last fourteen days. Updated ') + '<span id="esg-ago"></span>.' : 'No headlines are available right now.';
        if (items.length) M.ago($('esg-ago'), d.refreshed);
        M.ticker($('esg-ticker'), items.slice(0, 12).map(function (i) {
          return '<a class="tk" href="' + esc(i.url) + '" target="_blank" rel="noopener noreferrer"><b>' + esc(i.source) + '</b> ' + esc(i.title) + '</a>';
        }).join(''));
        render(first ? 0 : shown);
      })
      .catch(function () {
        if (seen === null) {
          $('esg-status').textContent = 'Headlines could not be loaded. Please try again later.';
          $('esg-fw').tBodies[0].innerHTML = '<tr><td colspan="2" class="muted">Not available.</td></tr>';
        }
      });
  }
  load();
  setInterval(function () { if (!document.hidden) load(); }, 5 * 60 * 1000);
})();
