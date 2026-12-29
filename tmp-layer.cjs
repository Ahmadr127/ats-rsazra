const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage();
  await p.setContent(`
    <style>
      @layer scrape { .wrap input { padding-left: 30px !important; } .wrap2 input { padding-left: 30px; } }
      .u-pl0 { padding-left: 0 !important; }
      .u-pl0n { padding-left: 0; }
    </style>
    <div class="wrap"><input id="a" class="u-pl0"></div>
    <div class="wrap2"><input id="b" class="u-pl0n"></div>
  `);
  const r = await p.evaluate(() => {
    const g = (id) => getComputedStyle(document.getElementById(id)).paddingLeft;
    return { layeredImportantVsUnlayeredImportant: g('a'), layeredNormalVsUnlayeredNormal: g('b') };
  });
  console.log(JSON.stringify(r));
  await b.close();
})();
