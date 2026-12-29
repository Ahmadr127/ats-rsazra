const fs = require('fs');

(async () => {
  // 1) utilities yang dihasilkan Tailwind (dari vite dev server)
  const res = await fetch('http://[::1]:5174/resources/css/career.css');
  const raw = await res.text();
  const i = raw.indexOf('__vite__css = "');
  let tw = raw.slice(i + 16);
  tw = JSON.parse('"' + tw.slice(0, tw.indexOf('"\n__vite__updateStyle')) + '"');
  const twClasses = new Set([...tw.matchAll(/^\.((?:\\.|[A-Za-z0-9_-])+)/gm)].map((m) => m[1].replace(/\\/g, '')));
  console.log('utilities Tailwind:', twClasses.size);

  // 2) class yang dipakai di 5 halaman career
  const pages = ['/', '/lowongan-kerja', '/lowongan-kerja/perawat-icu', '/program-kami', '/pusat-bantuan'];
  const used = new Set();
  for (const u of pages) {
    const html = await (await fetch('http://127.0.0.1:8123' + u)).text();
    for (const m of html.matchAll(/class="([^"]*)"/g)) for (const t of m[1].split(/\s+/)) if (t) used.add(t);
  }
  console.log('class dipakai di career:', used.size);

  // 3) class yang di-style CSS scrape
  const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
  const scrape = css.slice(0, css.indexOf('/* === Azra:'));
  const scrapeClasses = new Set([...scrape.matchAll(/\.(-?[A-Za-z_][\w-]*)/g)].map((m) => m[1]));

  // 4) irisan: dipakai di career, ada di Tailwind, dan di-style CSS scrape
  const collide = [...used].filter((c) => twClasses.has(c) && scrapeClasses.has(c));
  const out = [];
  out.push('utilities Tailwind: ' + twClasses.size);
  out.push('class dipakai career: ' + used.size);
  out.push('KOLISI: ' + collide.length);
  for (const c of collide.sort()) {
    const re = new RegExp('\\.' + c.replace(/[-]/g, '\\-') + '(?![\\w-])[^{}]*\\{[^{}]*\\}', 'g');
    const hits = [...scrape.matchAll(re)].slice(0, 2).map((m) => m[0].replace(/\s+/g, ' ').slice(0, 110));
    out.push('  .' + c + ' => ' + hits.join(' || '));
  }
  fs.writeFileSync('tmp-collide.txt', out.join('\n'), 'utf8');
  console.log('ok', collide.length);
})();
