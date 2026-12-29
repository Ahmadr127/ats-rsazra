const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
  const errs = [];
  p.on('console', (m) => { if (m.type() === 'error') errs.push(m.text().slice(0, 90)); });
  const pages = [['home', '/'], ['lowongan', '/lowongan-kerja'], ['detail', '/lowongan-kerja/perawat-icu'], ['program', '/program-kami'], ['bantuan', '/pusat-bantuan']];
  const out = {};
  for (const [n, u] of pages) {
    await p.goto('http://127.0.0.1:8123' + u, { waitUntil: 'load', timeout: 60000 });
    await p.waitForTimeout(900);
    out[n] = await p.evaluate(() => ({
      h: document.body.scrollHeight,
      w: document.documentElement.scrollWidth,
      broken: [...document.images].filter((i) => !i.complete || i.naturalWidth === 0).length,
      bodyFont: getComputedStyle(document.body).fontFamily.slice(0, 30),
      bodyBg: getComputedStyle(document.body).backgroundColor,
      btnBg: (() => { const b = document.querySelector('.azra-search-submit, .search-btn'); return b ? getComputedStyle(b).backgroundColor : null; })(),
      imgDisplay: (() => { const i = document.querySelector('img'); return i ? getComputedStyle(i).display : null; })(),
    }));
  }
  console.log(JSON.stringify({ out, errs: errs.slice(0, 5) }, null, 1));
  await b.close();
})();
