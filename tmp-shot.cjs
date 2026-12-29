const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
  await p.goto('http://127.0.0.1:8123/lowongan-kerja', { waitUntil: 'load', timeout: 60000 });
  await p.waitForTimeout(700);
  await p.screenshot({ path: 'shot-lowongan.png', clip: { x: 0, y: 250, width: 1440, height: 130 } });
  const info = await p.evaluate(() => {
    const row = document.querySelector('.azra-search-row');
    const kids = [...row.children].map((c) => {
      const r = c.getBoundingClientRect();
      return c.className.split(' ').slice(-1)[0] + ' x=' + Math.round(r.x) + '..' + Math.round(r.x + r.width);
    });
    const btn = row.querySelector('.azra-search-submit');
    const bcs = getComputedStyle(btn);
    return { kids, btnRadius: bcs.borderRadius, btnBorder: bcs.border };
  });
  console.log(JSON.stringify(info, null, 1));
  await b.close();
})();
