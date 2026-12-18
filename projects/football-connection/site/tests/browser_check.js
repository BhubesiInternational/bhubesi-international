const { chromium } = require('playwright');
(async () => {
  const B = process.argv[3] || 'http://127.0.0.1:8091', OUT = process.argv[2];
  const b = await chromium.launch(); const ctx = await b.newContext({ viewport: { width: 1280, height: 860 } });
  const p = await ctx.newPage(); const errs = [];
  p.on('console', m => { if (m.type() === 'error') errs.push(m.text()); });
  p.on('pageerror', e => errs.push('JS ' + e.message));
  for (const [n, u] of [['home', '/'], ['branches', '/branches'], ['marketplace', '/marketplace'], ['legends', '/legends'], ['partners', '/partners'], ['memorial', '/memorial'], ['tribute', '/memorial/ellis-park-2001'], ['gallery', '/gallery'], ['join', '/join']]) {
    errs.length = 0; await p.goto(B + u, { waitUntil: 'networkidle' });
    await p.screenshot({ path: `${OUT}/${n}.png` });
    console.log(n, errs.length ? 'ERRORS: ' + errs.join(' | ') : 'clean');
  }
  await p.goto(B + '/gallery?v=jerry-sikhosana', { waitUntil: 'networkidle' });
  const v = await p.$('#vgStage video');
  if (v) { await p.evaluate(() => { const x = document.querySelector('#vgStage video'); x.muted = true; return x.play(); }).catch(e => console.log('play err', e.message)); await p.waitForTimeout(1500);
    console.log('video', await p.evaluate(() => { const x = document.querySelector('#vgStage video'); return { ready: x.readyState, t: x.currentTime.toFixed(2), err: x.error && x.error.code }; })); }
  else console.log('no video element in stage', (await p.innerHTML('#vgStage')).slice(0, 200));
  await p.screenshot({ path: `${OUT}/gallery-playing.png` });
  // dialog form opens
  await p.goto(B + '/heritage?form=heritage-submit', { waitUntil: 'networkidle' }); console.log('dialog open', await p.$eval('dialog', d => d.open).catch(() => 'none'));
  await p.screenshot({ path: `${OUT}/dialog.png` });
  // admin
  await p.goto(B + '/sign-in'); await p.fill('input[name=email]', 'info@footballconnection.org'); await p.fill('input[name=pw]', 'Owner-Pass-2026!');
  await Promise.all([p.waitForNavigation(), p.click('form button[type=submit], form button:not([type])')]);
  for (const [n, u] of [['admin', '/admin'], ['admin-videos', '/admin/videos'], ['admin-memorial', '/admin/memorial?tab=all']]) { errs.length = 0; await p.goto(B + u, { waitUntil: 'networkidle' }); await p.screenshot({ path: `${OUT}/${n}.png`, fullPage: false }); console.log(n, errs.length ? 'ERRORS: ' + errs.join(' | ') : 'clean'); }
  const m = await b.newContext({ ...require('playwright').devices['iPhone 13'] }); const mp = await m.newPage();
  for (const [n, u] of [['m-home', '/'], ['m-memorial', '/memorial']]) { await mp.goto(B + u, { waitUntil: 'networkidle' }); await mp.screenshot({ path: `${OUT}/${n}.png` }); }
  await b.close();
})();
