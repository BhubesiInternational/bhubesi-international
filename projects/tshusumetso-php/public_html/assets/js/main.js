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
