/* Tshusumetso client portal: small enhancements. Every form works without this script. */
(function () {
  'use strict';
  var doc = document;

  function each(selector, fn, root) {
    Array.prototype.forEach.call((root || doc).querySelectorAll(selector), fn);
  }

  // Mobile menu
  each('.p-menu', function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', String(open));
      doc.body.classList.toggle('p-nav-open', open);
    });
  });

  // Ask before destructive actions
  doc.addEventListener('click', function (event) {
    var el = event.target.closest('[data-confirm]');
    if (el && !window.confirm(el.getAttribute('data-confirm'))) event.preventDefault();
  });

  // Print buttons
  each('[data-print]', function (btn) { btn.addEventListener('click', function () { window.print(); }); });

  // Committee: confirm a final decision
  each('[data-confirm-final]', function (btn) {
    btn.addEventListener('click', function (event) {
      var select = btn.form && btn.form.querySelector('select[name="status"]');
      if (!select || select.value === 'in_review') return;
      var label = select.options[select.selectedIndex].text;
      if (!window.confirm('Record the decision "' + label + '"? The client is emailed and the file moves on.')) event.preventDefault();
    });
  });

  // Filters and role selects that submit on change
  each('select[data-autosubmit]', function (select) {
    select.addEventListener('change', function () { select.form.submit(); });
  });

  // Copy recovery codes
  each('[data-copy]', function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy');
      var done = function () { btn.textContent = 'Copied'; setTimeout(function () { btn.textContent = 'Copy the codes'; }, 2000); };
      if (navigator.clipboard) navigator.clipboard.writeText(text).then(done);
    });
  });

  // File size check before a long upload fails on the server
  each('input[type="file"][data-max-bytes]', function (input) {
    input.addEventListener('change', function () {
      var max = parseInt(input.getAttribute('data-max-bytes'), 10);
      var file = input.files && input.files[0];
      input.setCustomValidity(file && file.size > max ? 'This file is larger than ' + Math.round(max / 1048576) + ' MB.' : '');
      input.reportValidity();
    });
  });

  // Repeatable rows in the onboarding pack: add a blank row without a page load
  each('[data-add-row]', function (btn) {
    var form = btn.form;
    var container = form && form.querySelector('[data-rows]');
    if (!container) return;
    btn.addEventListener('click', function (event) {
      var rows = container.querySelectorAll('[data-row]');
      var last = rows[rows.length - 1];
      var max = parseInt(container.getAttribute('data-max'), 10) || 40;
      var filled = Array.prototype.some.call(last.querySelectorAll('input:not([type="checkbox"]), textarea'), function (f) { return f.value.trim() !== ''; });
      event.preventDefault();
      if (!filled) { var first = last.querySelector('input, textarea'); if (first) first.focus(); return; }
      if (rows.length >= max) { window.alert('You can add up to ' + max + ' rows.'); return; }
      var index = rows.length;
      var clone = last.cloneNode(true);
      each('input, textarea', function (f) {
        f.name = f.name.replace(/^(rows|remove)\[\d+\]/, '$1[' + index + ']');
        if (f.type === 'checkbox') f.checked = false; else f.value = '';
      }, clone);
      var removeLabel = clone.querySelector('.p-check');
      if (removeLabel) removeLabel.remove();
      var num = clone.querySelector('[data-row-num]');
      if (num) num.textContent = String(index + 1);
      container.appendChild(clone);
      var focus = clone.querySelector('input, textarea');
      if (focus) focus.focus();
    });
  });

  // Warn before leaving the onboarding wizard with unsaved changes
  each('form[data-dirty-guard]', function (form) {
    var dirty = false;
    form.addEventListener('input', function () { dirty = true; });
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (event) {
      if (dirty) { event.preventDefault(); event.returnValue = ''; }
    });
  });

  // Authenticator QR code (library loaded only on the security page)
  var qr = doc.querySelector('[data-qr]');
  if (qr) {
    var script = doc.createElement('script');
    script.src = '/assets/vendor/qrcode-generator.js';
    script.onload = function () {
      if (typeof window.qrcode !== 'function') return;
      var code = window.qrcode(0, 'M');
      code.addData(qr.getAttribute('data-qr'));
      code.make();
      qr.innerHTML = code.createSvgTag({ cellSize: 5, margin: 4, scalable: true, alt: 'QR code for your authenticator app' });
    };
    doc.head.appendChild(script);
  }
})();
