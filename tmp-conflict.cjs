const { chromium } = require('playwright');
const fs = require('fs');

(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });

  const analyze = async (url, sels) => {
    await p.goto(url, { waitUntil: 'load', timeout: 60000 });
    await p.waitForTimeout(500);
    return p.evaluate((sels) => {
      const sheets = [...document.styleSheets].filter((s) => (s.href || '').includes('azra-landing.css'));
      const rules = [];
      const walk = (list, media) => {
        for (const r of list) {
          if (r.type !== 1 && r.cssRules) { walk(r.cssRules, r.conditionText || media); continue; }
          if (!r.selectorText) continue;
          rules.push({ sel: r.selectorText, css: r.style.cssText, media });
        }
      };
      for (const s of sheets) walk(s.cssRules, null);
      const spec = (sel) => {
        let a = 0, b2 = 0, c = 0;
        for (const part of sel.split(',')) {
          const t = part.trim();
          const ids = (t.match(/#[\w-]+/g) || []).length;
          const cls = (t.match(/\.[\w-]+|\[[^\]]+\]|:(?!:)[\w-]+/g) || []).length;
          const els = (t.replace(/[#.][\w-]+|\[[^\]]+\]|::?[\w-]+(\([^)]*\))?/g, '').match(/[a-zA-Z][\w-]*/g) || []).length;
          a += ids; b2 += cls; c += els;
        }
        return a * 10000 + b2 * 100 + c;
      };
      const out = {};
      for (const s of sels) {
        const el = document.querySelector(s);
        if (!el) { out[s] = null; continue; }
        const hits = [];
        for (const r of rules) {
          try { if (el.matches(r.sel)) hits.push({ sp: spec(r.sel), sel: r.sel.slice(0, 150), css: r.css.slice(0, 220), media: r.media }); } catch (e) {}
        }
        hits.sort((x, y) => y.sp - x.sp);
        out[s] = hits.slice(0, 12);
      }
      return out;
    }, sels);
  };

  const landing = await analyze('http://127.0.0.1:8123/', [
    '.iEwQFI .azra-unit-card',
    '.iEwQFI .azra-unit-card img',
    '.iEwQFI .azra-unit-card span',
    '.WSoUP .isomorphicTopbar img[alt="RS Azra"]',
    '.azra-search-row',
    '.azra-search-row .azra-search-input',
    '.azra-search-row .azra-search-input .ant-input-prefix',
    '.azra-search-row .azra-search-input input',
    '.azra-search-row .azra-search-select',
    '.azra-search-row .azra-search-submit',
    '.azra-sticky-search',
    '.azra-sticky-search__inner',
    '.azra-sticky-search__field',
    '.azra-sticky-search__select',
    '.azra-sticky-search__btn',
    '.WSoUP .isomorphicTopbar > .ant-row-flex-space-between > .menu-list-container',
  ]);
  const lowongan = await analyze('http://127.0.0.1:8123/lowongan-kerja', [
    '.azra-search-row',
    '.azra-search-row .azra-search-input',
    '.azra-search-row .azra-search-input input',
    '.azra-search-row .azra-filter-select',
    '.azra-search-row .azra-search-submit',
  ]);
  fs.writeFileSync('tmp-conflict.txt', JSON.stringify({ landing, lowongan }, null, 1), 'utf8');
  console.log('ok');
  await b.close();
})();
