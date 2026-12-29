const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });
  await p.goto('http://127.0.0.1:8123/lowongan-kerja', { waitUntil: 'load', timeout: 60000 });
  await p.waitForTimeout(700);
  await p.screenshot({ path: 'shot-lowongan.png', clip: { x: 0, y: 0, width: 1440, height: 560 } });
  await b.close();
  console.log('ok');
})();
