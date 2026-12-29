const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
  const errs = [];
  p.on('console', (m) => { if (m.type() === 'error') errs.push(m.text().slice(0, 120)); });
  p.on('requestfailed', (r) => errs.push('REQFAIL ' + r.url().slice(0, 100)));
  const out = [];
  for (const [n, u] of [['home', '/'], ['lowongan', '/lowongan-kerja'], ['bantuan', '/pusat-bantuan']]) {
    await p.goto('http://127.0.0.1:8123' + u, { waitUntil: 'load', timeout: 60000 });
    await p.waitForTimeout(700);
    const f = await p.evaluate(() => {
      const h1 = document.querySelector('h1, h2, h3');
      const body = document.body;
      return {
        h1: h1 ? getComputedStyle(h1).fontFamily : null,
        body: getComputedStyle(body).fontFamily,
        loaded: [...document.fonts].filter((x) => x.status === 'loaded').map((x) => x.family + ' ' + x.weight),
      };
    });
    out.push(n + ' | h1=' + f.h1 + ' | body=' + f.body + ' | fonts=' + JSON.stringify(f.loaded));
  }
  out.push('errors: ' + (errs.slice(0, 6).join(' | ') || 'none'));
  console.log(out.join('\n'));
  await b.close();
})();
