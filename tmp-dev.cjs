const fs = require('fs');

(async () => {
  const raw = await (await fetch('http://[::1]:5174/resources/css/career.css')).text();
  const i = raw.indexOf('__vite__css = "');
  const start = i + '__vite__css = "'.length;
  const end = raw.indexOf('"\n__vite__updateStyle');
  const css = JSON.parse('"' + raw.slice(start, end) + '"');
  fs.writeFileSync('tmp-dev.css', css, 'utf8');
  console.log('len', css.length);
  const has = (s) => css.includes(s);
  console.log('az:flex  ->', has('.az\\:flex'));
  console.log('az-flex  ->', has('.az-flex'));
  console.log('container->', /(^|\n)\.container\s*\{/.test(css));
  console.log('.flex    ->', /(^|\n)\.flex\s*\{/.test(css));
  console.log('layers   ->', (css.match(/@layer [a-z, ]+;/g) || []).slice(0, 3).join(' | '));
})();
