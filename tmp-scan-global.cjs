const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const cutIdx = css.indexOf('/* === Azra:');
const scrape = css.slice(0, cutIdx);
const re = /([^{}]+)\{([^{}]*)\}/g;
let m;
const out = [];
while ((m = re.exec(scrape))) {
  const sel = m[1].trim();
  if (!sel || /^@/.test(sel)) continue;
  const parts = sel.split(',').map((s) => s.trim());
  const noClass = parts.filter((p) => !/\./.test(p));
  if (noClass.length) out.push({ sel: noClass.join(', '), body: m[2].replace(/\s+/g, ' ').trim().slice(0, 110) });
}
const uniq = new Map();
for (const r of out) uniq.set(r.sel + '|' + r.body, r);
console.log('total element-level rules:', uniq.size);
for (const r of uniq.values()) {
  if (/^(input|select|button|textarea|img|body|html|a|span|div|\*)\b/.test(r.sel)) console.log('  ', r.sel.slice(0, 80), '=>', r.body.slice(0, 100));
}
