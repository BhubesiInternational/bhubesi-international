// ESG advisory page: the headline list with theme filters, and framework mentions, from /esg-data.php (cached on the server).
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };
  var LENS = { regulation: 'Regulation', finance: 'Finance', climate: 'Climate and energy', nature: 'Nature', social: 'Social', africa: 'Africa' };
  var PAGE = 15, items = [], lens = 'all', shown = PAGE;
  var when = function (ts) {
    return ts ? new Date(ts * 1000).toLocaleDateString('en-ZA', { day: 'numeric', month: 'short', timeZone: 'Africa/Johannesburg' }) : '';
  };

  function render() {
    var list = lens === 'all' ? items : items.filter(function (i) { return (i.lenses || []).indexOf(lens) !== -1; });
    var ul = $('esg-news');
    if (!list.length) ul.innerHTML = '<li class="empty">No recent headlines on this theme.</li>';
    else ul.innerHTML = list.slice(0, shown).map(function (i) {
      var tags = (i.lenses || []).map(function (k) { return LENS[k]; }).filter(Boolean).join(', ');
      return '<li><a href="' + esc(i.url) + '" target="_blank" rel="noopener noreferrer">' + esc(i.title) + '</a><span class="meta">' + esc(i.source) +
        (i.ts ? ' · ' + when(i.ts) : '') + (tags ? '<span class="tag">' + esc(tags) + '</span>' : '') + '</span></li>';
    }).join('');
    $('esg-more-wrap').hidden = list.length <= shown;
  }

  document.querySelectorAll('#esg-filter button').forEach(function (b) {
    b.addEventListener('click', function () {
      lens = b.dataset.lens; shown = PAGE;
      document.querySelectorAll('#esg-filter button').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      render();
    });
  });
  $('esg-more').addEventListener('click', function () { shown += PAGE; render(); });

  fetch('/esg-data.php', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
    .then(function (d) {
      items = d.items || [];
      var counts = d.lenses || {};
      document.querySelectorAll('#esg-filter [data-count]').forEach(function (b) {
        var k = b.dataset.count, n = k === 'all' ? items.length : counts[k] || 0; b.textContent = n;
      });
      var fw = Object.keys(d.frameworks || {}).map(function (k) { return [k, d.frameworks[k]]; }).filter(function (f) { return f[1] > 0; }).sort(function (a, b) { return b[1] - a[1]; });
      $('esg-fw').tBodies[0].innerHTML = fw.length ? fw.map(function (f) { return '<tr><td>' + esc(f[0]) + '</td><td>' + f[1] + '</td></tr>'; }).join('')
        : '<tr><td colspan="2" class="muted">No framework is named in recent headlines.</td></tr>';
      $('esg-status').textContent = items.length ? items.length + ' headlines from ' + (d.sources || 0) + ' publishers in the last fourteen days.' : 'No headlines are available right now.';
      render();
    })
    .catch(function () {
      $('esg-status').textContent = 'Headlines could not be loaded. Please try again later.';
      $('esg-fw').tBodies[0].innerHTML = '<tr><td colspan="2" class="muted">Not available.</td></tr>';
    });
})();
