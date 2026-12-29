const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const scrape = css.slice(0, css.indexOf('/* === Azra:'));

const ruleRe = /([^{}]+)\{([^{}]*)\}/g;
const rules = [];
let m;
while ((m = ruleRe.exec(scrape))) {
  const sel = m[1].trim();
  if (!sel || /^@/.test(sel)) continue;
  rules.push({ sel, css: m[2].replace(/\s+/g, ' ').trim() });
}

const groups = {
  'SWwfg button': /\.SWwfg\s+button\b/,
  'topbar img': /isomorphicTopbar[^{]*img/,
  'placeholder': /::placeholder|-webkit-input-placeholder|:-ms-input-placeholder/,
  'global .card': /(^|[\s,>])\.card(?![\w-])/,
  'card span': /\.card\s+span\b|\bspan\s*\{/,
  'menu-list-container margin': /menu-list-container/,
  'ant-input base': /(^|[\s,>])\.ant-input(?![\w-])/,
  'select tag': /(^|[\s,>])select(?![\w-])/,
  'azra-* in scrape': /azra-(search|sticky|filter|unit)/,
};

const out = [];
for (const [name, re] of Object.entries(groups)) {
  const hits = rules.filter((r) => re.test(r.sel));
  out.push('=== ' + name + ' (' + hits.length + ' rule) ===');
  const seen = new Set();
  for (const h of hits) {
    const line = h.sel.slice(0, 120) + ' { ' + h.css.slice(0, 200) + ' }';
    if (seen.has(line)) continue;
    seen.add(line);
    out.push('  ' + line);
  }
}
fs.writeFileSync('tmp-check.txt', out.join('\n'), 'utf8');
console.log('ok', out.length);
