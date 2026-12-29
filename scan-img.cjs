const fs = require('fs');
const path = require('path');

const views = ['resources/views/career/landing.blade.php', 'resources/views/career/lowongan.blade.php', 'resources/views/career/lowongan-detail.blade.php', 'resources/views/career/program-kami.blade.php', 'resources/views/career/pusat-bantuan.blade.php', 'resources/views/career/layouts/astra.blade.php'];
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');

const refs = new Map(); // path -> {views:Set, sizes:Set, count}
const imgRe = /<img\b[^>]*>/g;
for (const v of views) {
  const h = fs.readFileSync(v, 'utf8');
  let m;
  while ((m = imgRe.exec(h))) {
    const tag = m[0];
    const src = /src="([^"]+)"/.exec(tag);
    if (!src) continue;
    const w = /width="(\d+)"/.exec(tag);
    const hh = /height="(\d+)"/.exec(tag);
    const key = src[1];
    if (!refs.has(key)) refs.set(key, { views: new Set(), sizes: new Set(), count: 0 });
    const e = refs.get(key);
    e.views.add(v.split('/').pop());
    e.sizes.add((w ? w[1] : '?') + 'x' + (hh ? hh[1] : '?'));
    e.count++;
  }
}
// background-image in views (inline style) + css url()
const styleRefs = new Set();
for (const v of views) {
  const h = fs.readFileSync(v, 'utf8');
  for (const m of h.matchAll(/url\(['"]?([^)'"]+)['"]?\)/g)) styleRefs.add(m[1]);
}
const cssUrls = [...new Set([...css.matchAll(/url\(['"]?([^)'"]+)['"]?\)/g)].map((m) => m[1]))];

console.log('== img src refs: ' + refs.size);
[...refs.entries()].sort((a, b) => b[1].count - a[1].count).forEach(([k, v]) => console.log('  ' + k + ' x' + v.count + ' [' + [...v.sizes].join(',') + '] ' + [...v.views].join(',')));
console.log('== inline style url() refs: ' + styleRefs.size);
[...styleRefs].forEach((s) => console.log('  ' + s));
console.log('== css url() refs: ' + cssUrls.length);
cssUrls.forEach((s) => console.log('  ' + s));
