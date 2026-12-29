const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const scrape = css.slice(0, css.indexOf('/* === Azra:'));
const ruleRe = /([^{}]+)\{([^{}]*)\}/g;
let m;
const targets = [
  /\.iWpMyl \.search-btn/,
  /\.iWpMyl \.searchInput/,
  /\.ant-input-prefix/,
  /\.ant-input-affix-wrapper/,
  /\.iEwQFI \.card span/,
  /\.iEwQFI span/,
  /\.menu-list-container/,
  /\.ant-col\b/,
  /\.isomorphicTopbar/,
  /^select\b/,
  /^option\b/,
  /\.search-btn/,
];
const out = [];
while ((m = ruleRe.exec(scrape))) {
  const sel = m[1].trim();
  if (!sel || /^@/.test(sel)) continue;
  const hit = targets.find((re) => re.test(sel));
  if (hit) out.push(sel.slice(0, 100) + ' { ' + m[2].replace(/\s+/g, ' ').trim().slice(0, 300) + ' }');
}
fs.writeFileSync('tmp-rules2.txt', [...new Set(out)].join('\n'), 'utf8');
console.log('rules', new Set(out).size);
