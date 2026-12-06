(function () {
  // Mobile menu: adds a Menu button to the header and opens the main navigation as a panel on small screens.
  var top = document.querySelector('header.top'), nav = top && top.querySelector('.nav');
  if (!top || !nav) return;
  nav.id = nav.id || 'site-nav';
  var b = document.createElement('button');
  b.type = 'button'; b.className = 'nav-toggle'; b.setAttribute('aria-controls', nav.id); b.setAttribute('aria-expanded', 'false');
  b.innerHTML = '<span class="nav-bars" aria-hidden="true"><i></i><i></i><i></i></span><span class="nav-lbl">Menu</span>';
  top.appendChild(b);
  function set(open) { top.classList.toggle('nav-open', open); b.setAttribute('aria-expanded', String(open)); b.querySelector('.nav-lbl').textContent = open ? 'Close' : 'Menu'; }
  b.addEventListener('click', function () { set(!top.classList.contains('nav-open')); });
  nav.addEventListener('click', function (e) { if (e.target.closest('a')) set(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && top.classList.contains('nav-open')) { set(false); b.focus(); } });
  var here = location.pathname.replace(/\/index\.html$/, '/');
  nav.querySelectorAll('a').forEach(function (a) { if (a.getAttribute('href') === here) a.setAttribute('aria-current', 'page'); });
})();
