const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage();
  await p.setContent(`
    <style>
      @layer utilities, scrape;
      @layer scrape {
        .wrap input { padding-left: 30px !important; }
        .wrap input { border-radius: 8px; }
      }
      @layer utilities {
        .pl-0 { padding-left: 0 !important; }
        .rounded-none { border-radius: 0 !important; }
      }
    </style>
    <div class="wrap"><input id="a" class="pl-0 rounded-none"></div>
  `);
  const r = await p.evaluate(() => {
    const cs = getComputedStyle(document.getElementById('a'));
    return { paddingLeft: cs.paddingLeft, borderRadius: cs.borderRadius };
  });
  console.log('utilities-sebelum-scrape =>', JSON.stringify(r));
  await b.close();
})();
