const fs = require('fs');
const path = require('path');

const DIR = 'public/images/landing';
const PLACEHOLDER = '/images/placeholder.svg';
const views = [
  'resources/views/career/landing.blade.php',
  'resources/views/career/lowongan.blade.php',
  'resources/views/career/lowongan-detail.blade.php',
  'resources/views/career/program-kami.blade.php',
  'resources/views/career/pusat-bantuan.blade.php',
  'resources/views/career/layouts/astra.blade.php',
];

// aset non-foto yang dipertahankan (ikon, dekorasi, pola, ilustrasi SVG)
const keep = (p) => {
  const f = p.split('/').pop();
  if (p.includes('/deco/')) return !/mobilePoster/i.test(f);
  if (/img-icon|list-icon|whatsapp-icon|alert\.webp|banner-decor|filter-icon|enroll-agenda-icon/i.test(f)) return true;
  if (/^(165-x|166-img|167-img)\.webp$/.test(f)) return true;
  if (/^(003|004|018|019|021|022|027|032)-/.test(f)) return true;
  if (/^pages\/.*\.svg$/.test(f)) return true;
  if (/^pages\/detail-\d+\.webp$/.test(f)) return true;
  return false;
};

let replaced = 0;
for (const v of views) {
  let h = fs.readFileSync(v, 'utf8');
  h = h.replace(/(<img\b[^>]*?src=")(\/images\/landing\/[^"]+)(")/g, (m, a, src, c) => {
    if (keep(src)) return m;
    replaced++;
    return a + PLACEHOLDER + c;
  });
  fs.writeFileSync(v, h, 'utf8');
}

const cssPath = 'public/css/azra-landing.css';
let css = fs.readFileSync(cssPath, 'utf8');
let cssReplaced = 0;
css = css.replace(/url\((['"]?)(\/images\/landing\/[^)'"]+)\1\)/g, (m, q, p) => {
  if (keep(p)) return m;
  cssReplaced++;
  return `url(${q}${PLACEHOLDER}${q})`;
});
fs.writeFileSync(cssPath, css, 'utf8');

// hapus semua file landing yang tidak dipertahankan
const deleted = [];
const kept = [];
(function walk(dir, rel = '') {
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, e.name);
    const r = rel ? rel + '/' + e.name : e.name;
    if (e.isDirectory()) { walk(full, r); continue; }
    if (keep('/images/landing/' + r)) { kept.push(r); continue; }
    fs.unlinkSync(full);
    deleted.push(r);
  }
})(DIR);
(function prune(dir) {
  for (const e of fs.readdirSync(dir, { withFileTypes: true })) {
    if (!e.isDirectory()) continue;
    const full = path.join(dir, e.name);
    prune(full);
    if (fs.readdirSync(full).length === 0) fs.rmdirSync(full);
  }
})(DIR);

console.log('img -> placeholder:', replaced, '| css url -> placeholder:', cssReplaced);
console.log('file dihapus:', deleted.length);
console.log('file disimpan:', kept.length, '->', kept.sort().join(', '));
