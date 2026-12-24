import sharp from 'sharp';
import fs from 'node:fs';
import path from 'node:path';
const root = 'abcsky/misc/img';
const files = fs.readdirSync(root, {recursive: true}).map(f => f.replace(/\\/g, '/')).filter(f => /\.(webp|jpe?g|png)$/i.test(f)).sort();
const rows = [];
let bytes = 0;
for (const f of files) {
  const file = path.join(root, f);
  const {width, height} = await sharp(file).metadata();
  bytes += fs.statSync(file).size;
  rows.push(`  '${f.replace(/\.webp$/i, '')}' => [${width}, ${height}],`);
}
fs.writeFileSync('abcsky/lib/imgSizes.php', `<?php\ndefined('ABSPATH') || exit;\nreturn [\n${rows.join('\n')}\n];`);
console.log(`${files.length} images, ${(bytes / 1048576).toFixed(1)} MB`);