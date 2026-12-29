const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const scrape = css.slice(0, css.indexOf('/* === Azra:'));
const ruleRe = /([^{}]+)\{([^{}]*)\}/g;
let m;
const wanted = [/^\.container\b/, /\.container\s*\{/, /\.eFaAeO\b/, /\.oOAcJ\b/, /\.ixYEga\b/, /\.iWpMyl\b/, /\.sc-ksYbfQ/, /\.sc-kgAjT/];
const out = [];
while ((m = ruleRe.exec(scrape))) {
  const sel = m[1].trim();
  if (!sel || /^@/.test(sel)) continue;
  if (wanted.some((re) => re.test(sel))) out.push(sel.slice(0, 120) + ' { ' + m[2].replace(/\s+/g, ' ').trim().slice(0, 260) + ' }');
}
fs.writeFileSync('tmp-rules3.txt', [...new Set(out)].join('\n'), 'utf8');
console.log('rules', new Set(out).size);
