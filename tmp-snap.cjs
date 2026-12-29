const { chromium } = require('playwright');
const fs = require('fs');
const tag = process.argv[2] || 'base';
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
  const pages = [['home', '/'], ['lowongan', '/lowongan-kerja'], ['detail', '/lowongan-kerja/perawat-icu'], ['program', '/program-kami'], ['bantuan', '/pusat-bantuan']];
  const info = {};
  for (const [n, u] of pages) {
    await p.goto('http://127.0.0.1:8123' + u, { waitUntil: 'load', timeout: 60000 });
    await p.waitForTimeout(800);
    await p.evaluate(() => window.scrollTo(0, 0));
    await p.waitForTimeout(200);
    await p.screenshot({ path: `snap-${tag}-${n}.png`, fullPage: true });
    info[n] = await p.evaluate(() => ({
      h: document.body.scrollHeight,
      w: document.documentElement.scrollWidth,
      broken: [...document.images].filter((i) => !i.complete || i.naturalWidth === 0).length,
    }));
  }
  fs.writeFileSync(`snap-${tag}.json`, JSON.stringify(info));
  console.log(JSON.stringify(info));
  await b.close();
})();
