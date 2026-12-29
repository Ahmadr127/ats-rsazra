const fs = require('fs');
const views = [
  'resources/views/career/landing.blade.php',
  'resources/views/career/lowongan.blade.php',
  'resources/views/career/lowongan-detail.blade.php',
  'resources/views/career/program-kami.blade.php',
  'resources/views/career/pusat-bantuan.blade.php',
  'resources/views/career/layouts/astra.blade.php',
];
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const counts = new Map();
for (const v of views) {
  const h = fs.readFileSync(v, 'utf8');
  for (const m of h.matchAll(/src="(\/images\/landing\/[^"]+)"/g)) counts.set(m[1], (counts.get(m[1]) || 0) + 1);
  for (const m of h.matchAll(/url\(['"]?(\/images\/landing\/[^)'"]+)['"]?\)/g)) counts.set(m[1], (counts.get(m[1]) || 0) + 1);
}
for (const m of css.matchAll(/url\(['"]?(\/images\/landing\/[^)'"]+)['"]?\)/g)) counts.set(m[1], (counts.get(m[1]) || 0) + 1);
const out = [...counts.entries()].map(([k, n]) => n + '\t' + k + '\t' + (fs.existsSync('public' + k) ? Math.round(fs.statSync('public' + k).size / 1024) + 'KB' : 'MISSING'));
fs.writeFileSync('used-assets.txt', out.sort().join('\n'), 'utf8');
console.log('used assets:', counts.size);
