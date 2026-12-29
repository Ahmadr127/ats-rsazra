const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const scrape = css.slice(0, css.indexOf('/* === Azra:'));

function findRules(re, max = 40) {
  const out = [];
  const ruleRe = /([^{}]+)\{([^{}]*)\}/g;
  let m;
  while ((m = ruleRe.exec(scrape))) {
    const sel = m[1].trim();
    if (!sel || /^@/.test(sel)) continue;
    if (re.test(sel)) out.push(sel.slice(0, 120) + ' { ' + m[2].replace(/\s+/g, ' ').trim().slice(0, 160) + ' }');
    if (out.length >= max) break;
  }
  return [...new Set(out)];
}

console.log('=== .search-btn / .ant-btn (iWpMyl & ixYEga & global) ===');
findRules(/\.search-btn|\.ant-btn\b/, 25).forEach((r) => console.log(' ', r));
console.log('\n=== .searchInput ===');
findRules(/\.searchInput\b/, 12).forEach((r) => console.log(' ', r));
console.log('\n=== .azra / sticky ===');
findRules(/azra-/, 5).forEach((r) => console.log(' ', r));
console.log('\n=== menu-list-container margin ===');
findRules(/menu-list-container/, 12).forEach((r) => console.log(' ', r));
console.log('\n=== .iEwQFI .card ===');
findRules(/iEwQFI/, 25).forEach((r) => console.log(' ', r));
console.log('\n=== .isomorphicTopbar img ===');
findRules(/isomorphicTopbar.*img|img.*isomorphicTopbar/, 10).forEach((r) => console.log(' ', r));
console.log('\n=== .iWpMyl rules ===');
findRules(/iWpMyl/, 25).forEach((r) => console.log(' ', r));
console.log('\n=== .ixYEga rules ===');
findRules(/ixYEga/, 25).forEach((r) => console.log(' ', r));
