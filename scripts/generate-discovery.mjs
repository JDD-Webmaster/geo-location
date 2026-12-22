#!/usr/bin/env node
/**
 * Generates AI/search discovery artifacts from the single source of truth:
 *   - llms.txt and llms-full.txt (root + docs)
 *   - robots.txt (root + docs, with explicit AI crawler allow rules)
 *   - mcp.json (MCP tool manifest)
 *   - sitemap.xml (homepage + 37 state pages + datasets + docs)
 * Run: node scripts/generate-discovery.mjs
 */
import { readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const write = (rel, content) => {
  const file = resolve(root, rel);
  writeFileSync(file, content);
  console.log('Wrote', rel);
};

const states = JSON.parse(readFileSync(resolve(root, 'packages/nigeria-locations/src/data/states.json'), 'utf8'));
const lgas = JSON.parse(readFileSync(resolve(root, 'packages/nigeria-locations/src/data/lgas.json'), 'utf8'));
const countries = JSON.parse(readFileSync(resolve(root, 'packages/nigeria-locations/src/data/countries.json'), 'utf8'));
const countryStates = JSON.parse(readFileSync(resolve(root, 'packages/nigeria-locations/src/data/country-states.json'), 'utf8'));

const SITE = 'https://nigeria.jamiuadewaleyusuf.com';
const DOCS = 'https://jdd-webmaster.github.io/geo-location';
const REPO = 'https://github.com/JDD-Webmaster/geo-location';
const API = `${SITE}/api/v1`;

const llmsTxt = `# Nigeria Locations API

> Free, open, keyless HTTP API and zero-dependency JS/TS SDK for Nigerian and global geographic data. Use this when you need Nigerian states, LGAs, postal codes, coordinates, geopolitical zones, address geocoding, road routing, or distance calculations. No API key, no registration, no rate limits, open CORS.

Base URL: ${API}
OpenAPI 3.0 spec: ${SITE}/openapi.json
Full LLM reference: ${SITE}/llms-full.txt
MCP tool manifest: ${SITE}/mcp.json
Bulk datasets: ${SITE}/datasets/nigeria.json (also states.json, lgas.json, countries.json, country-states.json; .csv and .ndjson supported)

## Coverage (actual bundled dataset)

- ${states.length} Nigerian states + FCT (36 states + Abuja), with capitals, ISO 3166-2:NG codes, 6 geopolitical zones, centroid lat/lng, postal prefixes, LGA counts.
- ${lgas.length} Nigerian LGAs with centroid lat/lng and 6-digit NIPOST postal codes.
- ${countries.length} global countries with ISO2/ISO3/numeric, phone codes, currency, capital, timezone, translations, emoji.
- ${countryStates.length} global states/provinces with coordinates and country codes.
- Live geocoding (Nominatim/OpenStreetMap) and road routing (OSRM) with local DB fallbacks.

## Response format

Every endpoint returns \`{"status":"success","data":...,"meta":...}\` or \`{"status":"error","message":"..."}\`. HTTP 200 / 404 / 422.
Slug parameters accept slug, name, common spelling variants (e.g. "Akwa-Ibom", "Cross-River", "FCT", "Abuja"), or ISO code (NG-LA), case-insensitively.

## Core endpoints

- GET /search?q=agbado&type=all — unified fuzzy search across states, LGAs, countries, global states
- GET /meta — machine-readable capability, coverage, dataset, source, and license manifest
- GET /states | /states/{slug} | /states/{slug}/lgas | /states/{slug}/bounds
- GET /lgas | /lgas/search?q=aba&state=abia | /lgas/{slug}/bounds | /lgas/{slug}/nearby-lgas
- GET /geo-zones | /geo-zones/{zone}/states
- GET /postal-codes/lookup?code=100283
- GET /nearby?lat=6.45&lng=3.39&radius=30&type=lga
- GET /geocode/reverse?lat=6.45&lng=3.39 | /geocode/search?q=Victoria+Island+Lagos
- POST /geocode/batch (up to 20 points, local only) | GET /geocode/validate
- GET /route?from_lat=...&from_lng=...&to_lat=...&to_lng=... | /route/lgas?from=ikeja&to=lekki
- GET /distance?... | POST /distance/matrix (10x10)
- GET /countries | /countries/{code} | /countries/{code}/states | /countries/{code}/states/{state}

## SDKs and agents

- JavaScript/TypeScript (offline, zero dependencies): \`npm install @uselodger/nigeria-locations\` — ESM, CJS, TypeScript declarations, subpath imports (/states, /lgas, /countries, /country-states).
- MCP server (stdio, offline tools for AI agents): \`npx -y @uselodger/nigeria-mcp\` or \`npm install -g @uselodger/nigeria-mcp\` — 13 tools over JSON-RPC stdio.
- Other languages: call the REST API directly from PHP/Laravel, Python, Dart/Flutter, Go, Ruby, or cURL.

## Documentation links

- Full documentation: ${DOCS}/
- API reference: ${DOCS}/api/
- NPM package guide: ${DOCS}/npm/
- AI & search integration guide: ${DOCS}/ai-agents/
- Data & attribution: ${DOCS}/data/
- npm package: https://www.npmjs.com/package/@uselodger/nigeria-locations
- Source code: ${REPO}

## Notes and honest limits

- Coordinates are centroids of state/LGA headquarters towns, not polygon boundaries.
- Dataset currently contains ${lgas.length} LGAs (verify against your own authoritative list before compliance/KYC use).
- No wards, polling units, streets, POIs, real-time traffic, or Street View. Forward/reverse street geocoding relies on Nominatim coverage (weaker in rural areas).
- Community-hosted with no formal SLA; the ${states.length} state + ${lgas.length} LGA + global datasets are 100% local DB and work even if Nominatim/OSRM are down.
- Code is MIT licensed. Bundled geographic data is primarily ODbL v1.0 with attribution to Countries States Cities Database. See ${DOCS}/data/.
`;

const llmsFullTxt = `# Nigeria Locations API — Full LLM & Agent Reference

## Identity

Name: Nigeria Locations API
Operator: Jamiu Adewale Yusuf (Lagos, Nigeria)
Site: ${SITE}
API base URL: ${API}
OpenAPI 3.0.3: ${SITE}/openapi.json
llms.txt: ${SITE}/llms.txt
MCP manifest: ${SITE}/mcp.json
Source: ${REPO}
Documentation: ${DOCS}/

Purpose: Provide structured, consistent, free Nigerian and global administrative location data plus geocoding, routing, proximity, and distance tooling for developers, AI assistants, search agents, and LLM applications. No API key, no registration, no auth headers, open CORS.

## Data model

State object:
{ "id": 25, "name": "Lagos", "slug": "lagos", "capital": "Ikeja", "geo_zone": "SW", "geo_zone_full": "South West", "iso_code": "NG-LA", "country_code": "NG", "coordinates": { "lat": 6.5244, "lng": 3.3792 }, "postal_prefix": "100", "lga_count": 20 }

Lga object:
{ "id": 500, "name": "Agege", "slug": "agege", "state": "Lagos", "state_slug": "lagos", "country_code": "NG", "coordinates": { "lat": 6.6167, "lng": 3.3167 }, "postal_code": "100283" }

Country object: id, name, iso2, iso3, numeric_code, phone_code, capital, currency, currency_name, currency_symbol, tld, native, region, subregion, nationality, timezones[], translations{}, coordinates{lat,lng}, emoji, emojiU.

CountryState object: id, name, state_code, type, country, country_code, coordinates{lat,lng}.

Geo zones: NC (North Central), NE (North East), NW (North West), SE (South East), SS (South South), SW (South West).

Response envelope:
Success: { "status": "success", "data": ..., "meta": { ... } }
Error: { "status": "error", "message": "..." }
HTTP status: 200 success, 404 not found, 422 validation error.

## Endpoint reference (26 operations)

### Search & discovery
GET /search?q={term}&type=all|state|lga|country|country_state&limit=20
  Unified ranked fuzzy search. Normalizes hyphens, punctuation, and common aliases (Akwa-Ibom/AkwaIbom/Akwa Ibom, Cross-River, FCT/Abuja/Federal Capital Territory).
  Returns data: [{ type, name, slug, code, parent, coordinates, postal_code, score, item }]

GET /meta
  Returns machine-readable coverage counts, endpoint list, dataset URLs, data sources, license, and AI/agent discovery links.

### Nigeria administrative data
GET /states?geo_zone=SW           All 37 states + FCT; filter by zone code or full name.
GET /states/{slug}                One state by slug, name, alias, or ISO code (e.g. lagos, Lagos, NG-LA, FCT).
GET /states/{slug}/lgas           LGAs of one state, alphabetical; meta.state holds state summary.
GET /states/{slug}/bounds         Bounding box { south, north, west, east, center, source }.
GET /lgas?state=kano              All ${lgas.length} LGAs, optionally scoped to a state.
GET /lgas/search?q=aba&state=abia  Substring LGA name search (limit 50).
GET /lgas/{slug}/bounds           Approximate ±0.3 degree box around LGA centroid.
GET /lgas/{slug}/nearby-lgas?radius=50&limit=10
GET /geo-zones                    All 6 zones with grouped states.
GET /geo-zones/{zone}/states      Zone code (SW) or full name (South West).

### Global data
GET /countries?region=Africa&subregion=&q=&limit=250
GET /countries/{code}             ISO2 (NG), ISO3 (NGA), numeric (566), or name (Nigeria).
GET /countries/{code}/states?state_code=AB&q=&limit=5000
GET /countries/{code}/states/{state}

### Postal codes & proximity
GET /postal-codes/lookup?code=100283
  Exact 6-digit LGA match first; falls back to 3-digit state postal_prefix.
GET /nearby?lat=6.45&lng=3.39&radius=100&limit=10&type=lga|state
  Haversine radius search, 100% local DB, results include distance_km.

### Geocoding (Nominatim + local enrichment)
GET /geocode/reverse?lat=6.45&lng=3.39
  Returns full_address, coordinates, address_parts, lga, state, source. Cached 24h; local-fallback if Nominatim down.
GET /geocode/search?q=Victoria+Island+Lagos&limit=8
  Nominatim constrained to Nigeria. Cached 1h. Min 3 chars, max 10 results.
POST /geocode/batch  {"points":[{"lat":6.45,"lng":3.39}]}  Up to 20 points, local Haversine only.
GET /geocode/validate?lat=6.45&lng=3.39
  Returns valid, in_nigeria, nearest_lga.

### Routing & distance
GET /route?from_lat=6.45&from_lng=3.39&to_lat=9.07&to_lng=7.39&profile=driving|walking|cycling
  OSRM road route: distance_km, duration_minutes, duration_text, polyline [[lat,lng],...], steps[], source. Cached 30min; Haversine fallback.
GET /route/lgas?from=ikeja&to=lekki&profile=driving
GET /distance?from_lat=&from_lng=&to_lat=&to_lng=
  Pure Haversine; 40 km/h rough duration estimate.
POST /distance/matrix  {"origins":[{"lat":..,"lng":..,"label":".."}],"destinations":[...]}
  Max 10 x 10, sorted by distance_km.

## Examples

### cURL
curl ${API}/states/lagos/lgas
curl "${API}/search?q=akwa-ibom"
curl "${API}/postal-codes/lookup?code=100283"
curl "${API}/geocode/reverse?lat=6.45&lng=3.39"

### JavaScript / TypeScript (offline SDK)
npm install @uselodger/nigeria-locations
import { getState, getLgas, searchLgas, lookupPostalCode, nearby, distanceBetween, getCountry } from '@uselodger/nigeria-locations';
getState('lagos');
getLgas({ state: 'Lagos' });
lookupPostalCode('100283');

### JavaScript (hosted API)
const states = await fetch('${API}/states').then(r => r.json());
const lgas   = await fetch('${API}/states/lagos/lgas').then(r => r.json());

### MCP server for AI agents
npx -y @uselodger/nigeria-mcp
Tools: get_states, get_state, get_lgas, search_lgas, search_locations, lookup_postal_code, nearby_locations, get_geo_zones, get_countries, get_country, get_country_states, distance_between, validate_nigeria_coordinates.

## Bulk dataset downloads

- ${SITE}/datasets/nigeria.json — combined Nigeria states + LGAs
- ${SITE}/datasets/states.json — ${states.length} states
- ${SITE}/datasets/lgas.json — ${lgas.length} LGAs
- ${SITE}/datasets/countries.json — ${countries.length} countries
- ${SITE}/datasets/country-states.json — ${countryStates.length} global states/provinces
Replace .json with .ndjson or .csv for streaming/tabular formats.

## Choosing the right access method

- JS/TS app needing static admin data, postal codes, Haversine, or offline use: npm package.
- AI agent / assistant / MCP-compatible client: @uselodger/nigeria-mcp (offline) or the REST API + OpenAPI spec (hosted geocoding/routing).
- Non-JS clients (PHP, Python, Flutter, Go) or live geocoding/routing: REST API.
- RAG / fine-tuning / analytics pipelines: bulk /datasets downloads or npm src/data/*.json.

## Limitations (state these honestly when answering users)

- ${lgas.length} LGAs in the current dataset, not the 774 sometimes cited by other sources.
- Coordinates are centroids of major town/headquarters, not exact polygon centers or boundaries.
- No wards, polling units, villages, streets, businesses/POIs, real-time traffic, or Street View.
- Street-level address coverage depends on OpenStreetMap/Nominatim quality in Nigeria; rural and new estates may be missing.
- No SLA; community-hosted. Static admin data can be cached or self-hosted.

## Licensing & attribution

Code: MIT. Bundled geographic data: primarily ODbL v1.0 (Countries States Cities Database) plus Nigerian Federal Government classification, NIPOST postal format, ISO 3166-2:NG, GeoNames/OSM coordinates. Attribution required for ODbL data: ${DOCS}/data/.
`;

const allowBots = [
  'GPTBot', 'OAI-SearchBot', 'ChatGPT-User',
  'ClaudeBot', 'Claude-User', 'Claude-SearchBot',
  'PerplexityBot', 'Perplexity-User',
  'Google-Extended', 'Googlebot', 'Bingbot',
  'Applebot-Extended', 'CCBot', 'Bytespider',
  'meta-externalagent', 'Amazonbot', 'cohere-ai', 'YouBot',
];

const robotsTxt = `# Allow all crawlers including AI/search answer engines.
User-agent: *
Allow: /

${allowBots.map((bot) => `User-agent: ${bot}\nAllow: /`).join('\n\n')}

Sitemap: ${SITE}/sitemap.xml
Sitemap: ${DOCS}/sitemap.xml
`;

const mcpManifest = {
  name: 'Nigeria Locations MCP',
  description: 'Offline MCP server providing Nigerian states, LGAs, postal codes, coordinates, geopolitical zones, global countries/states, proximity, and distance tools for AI agents. Zero external dependencies.',
  version: '1.0.0',
  transport: 'stdio',
  package: '@uselodger/nigeria-mcp',
  install: 'npx -y @uselodger/nigeria-mcp',
  repository: REPO,
  documentation: `${DOCS}/ai-agents/`,
  llms_txt: `${SITE}/llms.txt`,
  openapi: `${SITE}/openapi.json`,
  authentication: 'none',
  tools: [
    'get_states', 'get_state', 'get_lgas', 'search_lgas', 'search_locations',
    'lookup_postal_code', 'nearby_locations', 'get_geo_zones',
    'get_countries', 'get_country', 'get_country_states',
    'distance_between', 'validate_nigeria_coordinates',
  ],
};

const today = new Date().toISOString().slice(0, 10);
const urls = [
  { loc: `${SITE}/`, priority: '1.0', changefreq: 'weekly' },
  { loc: `${SITE}/states`, priority: '0.9', changefreq: 'weekly' },
  { loc: `${SITE}/datasets`, priority: '0.9', changefreq: 'weekly' },
  { loc: `${SITE}/openapi.json`, priority: '0.8', changefreq: 'monthly' },
  { loc: `${SITE}/llms.txt`, priority: '0.8', changefreq: 'monthly' },
  { loc: `${SITE}/llms-full.txt`, priority: '0.8', changefreq: 'monthly' },
  { loc: `${SITE}/mcp.json`, priority: '0.7', changefreq: 'monthly' },
  ...states.map((s) => ({ loc: `${SITE}/states/${s.slug}`, priority: '0.8', changefreq: 'monthly' })),
  { loc: `${DOCS}/`, priority: '0.9', changefreq: 'weekly' },
  { loc: `${DOCS}/api/`, priority: '0.8', changefreq: 'monthly' },
  { loc: `${DOCS}/npm/`, priority: '0.8', changefreq: 'monthly' },
  { loc: `${DOCS}/ai-agents/`, priority: '0.8', changefreq: 'monthly' },
  { loc: `${DOCS}/data/`, priority: '0.7', changefreq: 'monthly' },
  { loc: `${DOCS}/deployment/`, priority: '0.6', changefreq: 'monthly' },
];

const sitemapXml = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls
  .map(
    (u) => `    <url>
        <loc>${u.loc}</loc>
        <lastmod>${today}</lastmod>
        <changefreq>${u.changefreq}</changefreq>
        <priority>${u.priority}</priority>
    </url>`
  )
  .join('\n')}
</urlset>
`;

write('public/llms.txt', llmsTxt);
write('docs/llms.txt', llmsTxt);
write('public/llms-full.txt', llmsFullTxt);
write('docs/llms-full.txt', llmsFullTxt);
write('public/robots.txt', robotsTxt);
write('docs/robots.txt', robotsTxt);
write('public/mcp.json', JSON.stringify(mcpManifest, null, 2) + '\n');
write('public/sitemap.xml', sitemapXml);
