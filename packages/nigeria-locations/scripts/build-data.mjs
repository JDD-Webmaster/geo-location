/**
 * Rebuilds package data from this repository's canonical sources:
 *   - Nigeria states/LGAs: Laravel seeders
 *   - Global countries/states: database/data/*.json
 *
 * Run from the package dir: node scripts/build-data.mjs
 */
import { copyFileSync, readFileSync, writeFileSync } from 'node:fs';
import { resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = dirname(fileURLToPath(import.meta.url));
const repoRoot = resolve(__dirname, '../../..');

function slugify(str) {
  return String(str).toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
}

function extractStates(php) {
  const m = php.match(/\$states\s*=\s*\[(.*?)\];\s*foreach/s);
  if (!m) throw new Error('Could not find states array in StateSeeder.php');
  const block = m[1];
  const states = [];
  const itemRe = /\[(.*?)\]/gs;
  for (const item of block.matchAll(itemRe)) {
    const chunk = item[1];
    if (!chunk.includes("'name'")) continue;
    const getStr = (key) => (chunk.match(new RegExp(`'${key}'\\s*=>\\s*'([^']*)'`)) || [])[1] ?? null;
    const getNum = (key) => {
      const mm = chunk.match(new RegExp(`'${key}'\\s*=>\\s*([0-9.\\-]+)`));
      return mm ? Number(mm[1]) : null;
    };
    states.push({
      name: getStr('name'),
      slug: getStr('slug'),
      capital: getStr('capital'),
      geo_zone: getStr('geo_zone'),
      geo_zone_full: getStr('geo_zone_full'),
      lat: getNum('lat'),
      lng: getNum('lng'),
      postal_prefix: getStr('postal_prefix'),
      iso_code: getStr('iso_code'),
      country_code: 'NG',
    });
  }
  return states;
}

function extractLgas(php, states) {
  const stateByName = new Map(states.map((s) => [s.name, s]));
  const parts = php.split(/\n\s+'([^']+)'\s+=>\s+\[/);
  const flat = [];
  for (let i = 1; i < parts.length; i += 2) {
    const stateName = parts[i];
    const content = parts[i + 1];
    const state = stateByName.get(stateName);
    const rowRe = /\['([^']+)',\s*([0-9.\-]+),\s*([0-9.\-]+),\s*'([^']+)'\]/g;
    for (const rm of content.matchAll(rowRe)) {
      flat.push({
        name: rm[1],
        slug: slugify(rm[1]),
        state: stateName,
        state_slug: state ? state.slug : slugify(stateName),
        lat: Number(rm[2]),
        lng: Number(rm[3]),
        postal_code: rm[4],
        country_code: 'NG',
      });
    }
  }
  flat.sort((a, b) => (a.state + a.name).localeCompare(b.state + b.name));
  return flat;
}

const statePhp = readFileSync(resolve(repoRoot, 'database/seeders/StateSeeder.php'), 'utf8');
const lgaPhp = readFileSync(resolve(repoRoot, 'database/seeders/LgaSeeder.php'), 'utf8');

const states = extractStates(statePhp);
const lgas = extractLgas(lgaPhp, states);

writeFileSync(resolve(__dirname, '../src/data/states.json'), JSON.stringify(states, null, 2) + '\n');
writeFileSync(resolve(__dirname, '../src/data/lgas.json'), JSON.stringify(lgas) + '\n');

for (const file of ['countries.json', 'country-states.json']) {
  copyFileSync(
    resolve(repoRoot, 'database/data', file),
    resolve(__dirname, '../src/data', file)
  );
}

console.log(`Wrote ${states.length} Nigeria states, ${lgas.length} LGAs, and copied global country datasets.`);
