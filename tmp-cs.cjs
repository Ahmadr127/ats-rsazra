const { chromium } = require('playwright');
const fs = require('fs');
(async () => {
  const b = await chromium.launch({ channel: 'chrome' });
  const p = await b.newPage({ viewport: { width: 1440, height: 900 } });

  const dump = async (url, selectors) => {
    await p.goto(url, { waitUntil: 'load', timeout: 60000 });
    await p.waitForTimeout(600);
    return p.evaluate((sels) => {
      const props = ['display', 'position', 'flex', 'flexDirection', 'alignItems', 'justifyContent', 'gap', 'flexWrap', 'height', 'width', 'minWidth', 'maxWidth', 'padding', 'margin', 'border', 'borderRadius', 'borderColor', 'background', 'color', 'fontSize', 'fontWeight', 'lineHeight', 'textAlign', 'overflow', 'textOverflow', 'whiteSpace', 'objectFit', 'boxShadow', 'transform', 'opacity', 'visibility', 'zIndex'];
      const out = {};
      for (const s of sels) {
        const el = document.querySelector(s);
        if (!el) { out[s] = null; continue; }
        const cs = getComputedStyle(el);
        const o = {};
        for (const pr of props) o[pr] = cs[pr];
        out[s] = o;
      }
      return out;
    }, selectors);
  };

  const landing = await dump('http://127.0.0.1:8123/', [
    '.azra-search-row',
    '.azra-search-row .azra-search-input',
    '.azra-search-row .azra-search-input input',
    '.azra-search-row .azra-search-select',
    '.azra-search-row .azra-search-submit',
    '.azra-sticky-search',
    '.azra-sticky-search__inner',
    '.azra-sticky-search__field',
    '.azra-sticky-search__field input',
    '.azra-sticky-search__select',
    '.azra-sticky-search__btn',
    '.WSoUP .menu-list-container',
    '.WSoUP .isomorphicTopbar img[alt="RS Azra"]',
    '.iEwQFI .azra-unit-card',
    '.iEwQFI .azra-unit-card img',
    '.iEwQFI .azra-unit-card span',
  ]);
  const lowongan = await dump('http://127.0.0.1:8123/lowongan-kerja', [
    '.azra-search-row',
    '.azra-search-row .azra-search-input',
    '.azra-search-row .azra-search-input input',
    '.azra-search-row .azra-filter-select',
    '.azra-search-row .azra-search-submit',
  ]);
  const keep = ['display', 'position', 'flex', 'gap', 'height', 'padding', 'border', 'borderRadius', 'background', 'color', 'fontSize', 'fontWeight', 'zIndex', 'transform', 'opacity', 'visibility'];
  const lines = [];
  for (const [k, v] of Object.entries(landing)) {
    if (!v) { lines.push(k + ' => null'); continue; }
    const o = {};
    for (const pr of keep) if (v[pr] && v[pr] !== 'none' && v[pr] !== 'normal' && v[pr] !== 'auto' && v[pr] !== '0px' && v[pr] !== 'rgba(0, 0, 0, 0)' && v[pr] !== 'static') o[pr] = v[pr];
    lines.push(k + ' => ' + JSON.stringify(o));
  }
  lines.push('--- lowongan ---');
  for (const [k, v] of Object.entries(lowongan)) {
    if (!v) { lines.push(k + ' => null'); continue; }
    const o = {};
    for (const pr of keep) if (v[pr] && v[pr] !== 'none' && v[pr] !== 'normal' && v[pr] !== 'auto' && v[pr] !== '0px' && v[pr] !== 'rgba(0, 0, 0, 0)' && v[pr] !== 'static') o[pr] = v[pr];
    lines.push(k + ' => ' + JSON.stringify(o));
  }
  fs.writeFileSync('tmp-cs.txt', lines.join('\n'), 'utf8');
  console.log('ok');
  await b.close();
})();
