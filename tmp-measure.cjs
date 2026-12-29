const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
  await p.goto('http://127.0.0.1:8123/lowongan-kerja', { waitUntil: 'load', timeout: 60000 });
  await p.waitForTimeout(600);
  const info = await p.evaluate(() => {
    const form = document.querySelector('.ixYEga form');
    const rows = [...form.querySelectorAll('.ant-col')].map((c) => {
      const r = c.getBoundingClientRect();
      const cs = getComputedStyle(c);
      return { cls: c.className.replace('ant-col ', '').slice(0, 40), x: Math.round(r.x), w: Math.round(r.width), pad: cs.padding, mar: cs.margin };
    });
    const inner = form.firstElementChild;
    const ics = getComputedStyle(inner);
    return { rowMargin: ics.margin, rows };
  });
  console.log(JSON.stringify(info, null, 1));
  await b.close();
})();
