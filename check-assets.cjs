const fs = require('fs');
const views = ['landing', 'lowongan', 'lowongan-detail', 'program-kami', 'pusat-bantuan', 'layouts/astra'].map((n) => 'resources/views/career/' + n + '.blade.php');
const miss = new Set();
const add = (p) => { if (!fs.existsSync('public' + p)) miss.add(p); };
for (const v of views) {
  const h = fs.readFileSync(v, 'utf8');
  for (const m of h.matchAll(/src="(\/images\/[^"]+)"/g)) add(m[1]);
  for (const m of h.matchAll(/url\(['"]?(\/images\/[^)'"]+)/g)) add(m[1]);
}
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
for (const m of css.matchAll(/url\(['"]?(\/images\/[^)'"]+)/g)) add(m[1]);
console.log('MISSING:', [...miss].join(', ') || '(none)');
console.log('placeholder exists:', fs.existsSync('public/images/placeholder.svg'));
