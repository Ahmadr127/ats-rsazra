const fs = require('fs');

// ---------- 1) kumpulkan class dari HTML ter-render 5 halaman ----------
(async () => {
  const pages = ['/', '/lowongan-kerja', '/lowongan-kerja/perawat-icu', '/program-kami', '/pusat-bantuan'];
  const used = new Set();
  for (const u of pages) {
    const html = await (await fetch('http://127.0.0.1:8123' + u)).text();
    for (const m of html.matchAll(/class="([^"]*)"/g)) {
      for (const t of m[1].split(/\s+/)) if (t) used.add(t);
    }
  }
  console.log('class terpakai di 5 halaman:', used.size);

  // ---------- 2) parse azra-landing.css ----------
  const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
  // pisahkan blok tambahan Azra (setelah penanda pertama)
  const marker = '/* === Azra:';
  const cutIdx = css.indexOf(marker);
  const scrape = css.slice(0, cutIdx);
  const custom = css.slice(cutIdx);
  console.log('CSS scrape:', scrape.length, 'bytes | CSS tambahan Azra:', custom.length, 'bytes');

  // ---------- 3) audit rule CSS scrape: kelas yang tidak dipakai ----------
  const rules = [];
  const re = /([^{}]+)\{([^{}]*)\}/g;
  let m;
  let total = 0;
  while ((m = re.exec(scrape))) {
    const sel = m[1].trim();
    const body = m[2];
    if (!sel || sel.startsWith('@') || /^@/.test(sel)) continue;
    rules.push({ sel, len: m[0].length });
    total += m[0].length;
  }
  // gabung semua kelas yang disebut di selector
  const usedRules = [];
  const deadRules = [];
  for (const r of rules) {
    const classes = [...r.sel.matchAll(/\.(-?[A-Za-z_][\w-]*)/g)].map((x) => x[1]);
    if (classes.length === 0) { usedRules.push(r); continue; } // selector tag/pseudo
    const hit = classes.some((c) => used.has(c));
    (hit ? usedRules : deadRules).push(r);
  }
  const sum = (a) => a.reduce((n, x) => n + x.len, 0);
  console.log('total rule scrape:', rules.length, '| bytes rule:', total);
  console.log('rule terpakai:', usedRules.length, '| bytes:', sum(usedRules));
  console.log('rule TIDAK terpakai (dead):', deadRules.length, '| bytes:', sum(deadRules));

  // top 15 dead class terbanyak
  const cnt = new Map();
  for (const r of deadRules) {
    for (const c of [...r.sel.matchAll(/\.(-?[A-Za-z_][\w-]*)/g)].map((x) => x[1])) {
      cnt.set(c, (cnt.get(c) || 0) + 1);
    }
  }
  console.log('\nTop dead classes (selector rules):');
  [...cnt.entries()].sort((a, b) => b[1] - a[1]).slice(0, 12).forEach(([c, n]) => console.log('  .' + c, n + ' rule'));

  // ---------- 4) audit blok tambahan Azra ----------
  const blocks = custom.split(/(?=\/\* === Azra:)/).filter(Boolean);
  console.log('\nBlok CSS tambahan Azra:');
  for (const b of blocks) {
    const title = b.split('*/')[0].replace('/* === Azra:', '').trim();
    const cls = new Set([...b.matchAll(/\.(-?[A-Za-z_][\w-]*)/g)].map((x) => x[1]));
    const hits = [...cls].filter((c) => used.has(c));
    console.log('  -', title, '|', b.length, 'bytes | kelas dipakai:', hits.join(', ') || '(tidak ada)');
  }
})();
