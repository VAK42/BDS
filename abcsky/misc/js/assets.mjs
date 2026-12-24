import fs from 'node:fs';
import path from 'node:path';
import {icons} from 'lucide';
import {build} from 'esbuild';
const theme = 'abcsky';
const pascal = s => s.split('-').map(w => w[0].toUpperCase() + w.slice(1)).join('');
const walk = dir => fs.readdirSync(dir, {recursive: true}).map(f => path.join(dir, f)).filter(f => f.endsWith('.php'));
const brands = {
  facebook: 'M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v9h4v-9h3l.5-4h-3.5V8.8c0-.5.3-.8.5-.8z',
  youtube: 'M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12 31 31 0 0 0 1 16.8a3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8zM9.8 15.1V8.9l5.8 3.1-5.8 3.1z',
  tiktok: 'M16.6 3c.4 2.2 1.9 3.8 4.4 4v3.4c-1.6.1-3.1-.4-4.4-1.2v6.6c0 3.4-2.6 6.2-6.1 6.2a6.1 6.1 0 0 1-6.1-6.2c0-3.6 3.1-6.4 6.8-6v3.5c-1.7-.3-3.3.9-3.3 2.6 0 1.5 1.2 2.6 2.6 2.6 1.6 0 2.6-1.1 2.6-2.9V3h3.5z',
};
const picks = JSON.parse(fs.readFileSync(`${theme}/lib/icons.json`, 'utf8'));
const names = new Set([...Object.keys(picks), 'mail', 'clock', 'phone', 'map-pin']);
const sources = [...walk(`${theme}/app`), ...walk(`${theme}/components`), ...walk(`${theme}/lib`), `${theme}/misc/js/app.js`];
for (const f of sources) {
  for (const m of fs.readFileSync(f, 'utf8').matchAll(/abcIcon\('([a-z0-9-]+)'/g)) if (!(m[1] in brands)) names.add(m[1]);
}
const symbol = name => {
  const node = icons[pascal(name)];
  if (!node) throw new Error(`Unknown icon: ${name}`);
  const body = node.map(([tag, attrs]) => `<${tag} ${Object.entries(attrs).map(([k, v]) => `${k}="${v}"`).join(' ')}/>`).join('');
  return `<symbol id="${name}" viewBox="0 0 24 24">${body}</symbol>`;
};
const brandSymbols = Object.entries(brands).map(([k, d]) => `<symbol id="${k}" viewBox="0 0 24 24"><path d="${d}" fill="currentColor" stroke="none"/></symbol>`);
fs.writeFileSync(`${theme}/misc/icons.svg`, `<svg xmlns="http://www.w3.org/2000/svg">${[...names].sort().map(symbol).join('')}${brandSymbols.join('')}</svg>`);
fs.mkdirSync(`${theme}/misc/fonts`, {recursive: true});
for (const set of ['latin', 'vietnamese']) {
  for (const weight of [400, 500, 600]) {
    fs.copyFileSync(`node_modules/@fontsource/be-vietnam-pro/files/be-vietnam-pro-${set}-${weight}-normal.woff2`, `${theme}/misc/fonts/${set}${weight}.woff2`);
  }
}
const bundle = (names, format) => build({
  entryPoints: names.map(n => `${theme}/misc/js/${n}.js`),
  outdir: `${theme}/misc/js`,
  outExtension: {'.js': '.min.js'},
  minify: true,
  format,
  target: 'es2020',
  charset: 'utf8',
});
await Promise.all([bundle(['app'], 'iife'), bundle(['i18n', 'i18nInfo'], 'esm')]);
console.log(`${names.size + brandSymbols.length} icons, 6 fonts, 3 scripts`);