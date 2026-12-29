const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const scrape = css.slice(0, css.indexOf('/* === Azra:'));
const ruleRe = /([^{}]+)\{([^{}]*)\}/g;
let m;
const out = [];
while ((m = ruleRe.exec(scrape))) {
  const sel = m[1].trim();
  if (!sel || /^@/.test(sel)) continue;
  const parts = sel.split(',').map((s) => s.trim()).filter((p) => !/\./.test(p));
  if (parts.length) out.push(parts.join(', ') + ' { ' + m[2].replace(/\s+/g, ' ').trim().slice(0, 130) + ' }');
}
const uniq = [...new Set(out)];
const interesting = uniq.filter((r) => /^(input|select|button|textarea|img|svg|body|html|a|span|div|\*|h1|h2|h3|p|label)\b/.test(r));
fs.writeFileSync('tmp-global.txt', 'total element-level: ' + uniq.length + '\n' + interesting.join('\n'), 'utf8');
console.log('ok', uniq.length, interesting.length);
