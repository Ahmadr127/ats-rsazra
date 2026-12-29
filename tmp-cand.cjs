const fs = require('fs');
const css = fs.readFileSync('public/css/azra-landing.css', 'utf8');
const scrape = css.slice(0, css.indexOf('/* === Azra:'));
const cand = ['fixed','flex','inline-flex','grid','hidden','block','relative','absolute','items-center','justify-between','gap-0','gap-2','mx-auto','w-full','min-w-0','h-10','h-9','px-3','py-3','bg-white','text-sm','text-white','font-bold','border','border-0','rounded-l-lg','rounded-r-lg','outline-none','cursor-pointer','shadow-lg','opacity-0','invisible','z-[999]','top-[4.375rem]','inset-x-0','flex-1','flex-none','basis-[220px]','min-w-[150px]','max-w-[1296px]','transition','duration-200','overflow-hidden','truncate','italic','leading-none','uppercase','order-1','grow','shrink-0','border-white','border-azra-line','bg-azra','hover:bg-azra-dark','placeholder:italic','max-lg:hidden','translate-y-0','opacity-100','visible','select-none','pointer-events-none','sr-only','antialiased'];
const out = [];
for (const c of cand) {
  const esc = c.replace(/[-\[\]\/%.:#()]/g, (m) => '\\' + m);
  const re = new RegExp('\\.' + esc + '(?![\\w-])[^{}]*\\{[^{}]*\\}');
  const m = scrape.match(re);
  if (m) out.push('.' + c + ' => ' + m[0].replace(/\s+/g, ' ').slice(0, 120));
}
fs.writeFileSync('tmp-cand.txt', 'total dicek: ' + cand.length + ', kolisi: ' + out.length + '\n' + out.join('\n'), 'utf8');
console.log('kolisi', out.length);
