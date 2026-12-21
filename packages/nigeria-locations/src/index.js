import { createRequire } from 'module';

const require = createRequire(import.meta.url);
const statesData = require('./data/states.json');
const lgasData = require('./data/lgas.json');
const countriesData = require('./data/countries.json');
const countryStatesData = require('./data/country-states.json');

const GEO_ZONES = {
  NC: 'North Central',
  NE: 'North East',
  NW: 'North West',
  SE: 'South East',
  SS: 'South South',
  SW: 'South West',
};

const ZONE_ALIASES = {
  nc: 'NC', 'north central': 'NC', 'north-central': 'NC',
  ne: 'NE', 'north east': 'NE', 'north-east': 'NE',
  nw: 'NW', 'north west': 'NW', 'north-west': 'NW',
  se: 'SE', 'south east': 'SE', 'south-east': 'SE',
  ss: 'SS', 'south south': 'SS', 'south-south': 'SS',
  sw: 'SW', 'south west': 'SW', 'south-west': 'SW',
};

function normalize(str) {
  return String(str ?? '').trim().toLowerCase();
}

function slugify(str) {
  return normalize(str)
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');
}

function resolveZone(input) {
  if (input == null) return null;
  const key = normalize(input);
  return ZONE_ALIASES[key] || (GEO_ZONES[input.toUpperCase?.()] ? input.toUpperCase() : null);
}

function haversineKm(lat1, lng1, lat2, lng2) {
  const toRad = (d) => (d * Math.PI) / 180;
  const R = 6371;
  const dLat = toRad(lat2 - lat1);
  const dLng = toRad(lng2 - lng1);
  const a =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
  return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function round(n, dp = 2) {
  const f = 10 ** dp;
  return Math.round(n * f) / f;
}

// ---- States ----

export function getStates(options = {}) {
  let out = statesData.slice();
  if (options.geo_zone) {
    const zone = resolveZone(options.geo_zone);
    if (!zone) return [];
    out = out.filter((s) => s.geo_zone === zone);
  }
  return out;
}

export function getState(identifier) {
  if (identifier == null) return null;
  const key = normalize(identifier);
  const keySlug = slugify(identifier);
  const keyUpper = String(identifier).trim().toUpperCase();
  return (
    statesData.find(
      (s) =>
        s.slug === keySlug ||
        normalize(s.name) === key ||
        s.iso_code.toUpperCase() === keyUpper
    ) || null
  );
}

export function resolveState(identifier) {
  return getState(identifier);
}

// ---- LGAs ----

export function getLgas(options = {}) {
  let out = lgasData.slice();
  if (options.state) {
    const state = getState(options.state);
    if (!state) return [];
    out = out.filter((l) => l.state_slug === state.slug);
  }
  return out;
}

export function getLgasByState(stateIdentifier) {
  const state = getState(stateIdentifier);
  if (!state) return null;
  return lgasData.filter((l) => l.state_slug === state.slug);
}

export function getLga(identifier, stateIdentifier) {
  if (identifier == null) return null;
  const key = normalize(identifier);
  const keySlug = slugify(identifier);

  let pool = lgasData;
  if (stateIdentifier) {
    const state = getState(stateIdentifier);
    if (!state) return null;
    pool = lgasData.filter((l) => l.state_slug === state.slug);
  }

  const matches = pool.filter((l) => l.slug === keySlug || normalize(l.name) === key);
  if (matches.length === 0) return null;
  if (matches.length === 1) return matches[0];
  // ambiguous name across states without state filter
  return matches;
}

export function searchLgas(query, options = {}) {
  const q = normalize(query);
  if (q.length < 2) return [];
  let pool = lgasData;
  if (options.state) {
    const state = getState(options.state);
    if (!state) return [];
    pool = lgasData.filter((l) => l.state_slug === state.slug);
  }
  const limit = options.limit ?? 50;
  return pool.filter((l) => normalize(l.name).includes(q)).slice(0, limit);
}

// ---- Geo Zones ----

export function getGeoZones() {
  const grouped = new Map();
  for (const s of statesData) {
    if (!grouped.has(s.geo_zone)) {
      grouped.set(s.geo_zone, {
        zone: s.geo_zone,
        zone_full: s.geo_zone_full,
        state_count: 0,
        states: [],
      });
    }
    const g = grouped.get(s.geo_zone);
    g.state_count += 1;
    g.states.push(s);
  }
  return Array.from(grouped.values()).sort((a, b) => a.zone.localeCompare(b.zone));
}

export function getStatesByZone(zone) {
  const resolved = resolveZone(zone);
  if (!resolved) return null;
  return statesData.filter((s) => s.geo_zone === resolved);
}

export function listZoneCodes() {
  return { ...GEO_ZONES };
}

// ---- Global countries and their states/provinces ----

export function getCountries(options = {}) {
  let out = countriesData.slice();

  if (options.region) {
    const region = normalize(options.region);
    out = out.filter((c) => normalize(c.region) === region);
  }

  if (options.subregion) {
    const subregion = normalize(options.subregion);
    out = out.filter((c) => normalize(c.subregion) === subregion);
  }

  if (options.q) {
    const q = normalize(options.q);
    out = out.filter((c) =>
      [c.name, c.iso2, c.iso3, c.numeric_code, c.capital, c.currency, c.phone_code]
        .some((value) => normalize(value).includes(q))
    );
  }

  return out.slice(0, options.limit ?? 250);
}

export function getCountry(identifier) {
  if (identifier == null) return null;
  const key = normalize(identifier);
  const keyUpper = String(identifier).trim().toUpperCase();

  return (
    countriesData.find(
      (c) =>
        c.iso2 === keyUpper ||
        c.iso3 === keyUpper ||
        c.numeric_code === String(identifier).trim() ||
        normalize(c.name) === key ||
        String(c.id) === String(identifier).trim()
    ) || null
  );
}

export function resolveCountry(identifier) {
  return getCountry(identifier);
}

export function searchCountries(query, options = {}) {
  return getCountries({ ...options, q: query });
}

export function getCountriesByRegion(region) {
  return getCountries({ region, limit: 250 });
}

export function getCountriesByPhoneCode(phoneCode) {
  if (phoneCode == null) return [];
  const code = String(phoneCode).replace(/^\+/, '').trim();
  return countriesData.filter((c) => c.phone_code === code);
}

export function getCountryStates(countryIdentifier, options = {}) {
  const country = getCountry(countryIdentifier);
  if (!country) return null;

  let out = countryStatesData.filter((s) => s.country_code === country.iso2);

  if (options.state_code) {
    const code = String(options.state_code).trim().toUpperCase();
    out = out.filter((s) => s.state_code === code);
  }

  if (options.q) {
    const q = normalize(options.q);
    out = out.filter((s) => normalize(s.name).includes(q) || normalize(s.state_code).includes(q));
  }

  return out.slice(0, options.limit ?? 5000);
}

export function getCountryState(countryIdentifier, stateIdentifier) {
  if (stateIdentifier == null) return null;
  const key = normalize(stateIdentifier);
  const keyUpper = String(stateIdentifier).trim().toUpperCase();

  const states = getCountryStates(countryIdentifier);
  if (!states) return null;

  return (
    states.find(
      (s) => s.state_code === keyUpper || normalize(s.name) === key || String(s.id) === String(stateIdentifier).trim()
    ) || null
  );
}

// ---- Postal codes ----

export function lookupPostalCode(code) {
  if (code == null) return null;
  const raw = String(code).trim();
  if (!raw) return null;

  const lga = lgasData.find((l) => l.postal_code === raw);
  if (lga) {
    const state = statesData.find((s) => s.slug === lga.state_slug) || null;
    return { postal_code: raw, match: 'lga', lga, state };
  }

  const prefix = raw.slice(0, 3);
  const state = statesData.find((s) => s.postal_prefix === prefix) || null;
  if (state) {
    return { postal_code: raw, match: 'state_prefix', lga: null, state };
  }

  return null;
}

// ---- Geospatial ----

export function nearby(options = {}) {
  const lat = Number(options.lat);
  const lng = Number(options.lng);
  if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
    throw new TypeError('lat and lng must be valid numbers');
  }
  const radiusKm = options.radiusKm ?? options.radius ?? 100;
  const limit = options.limit ?? 10;
  const type = options.type ?? 'lga';

  const pool = type === 'state' ? statesData : lgasData;

  return pool
    .filter((item) => item.lat != null && item.lng != null)
    .map((item) => {
      const distance_km = haversineKm(lat, lng, item.lat, item.lng);
      return { ...item, distance_km: round(distance_km, 2) };
    })
    .filter((item) => item.distance_km <= radiusKm)
    .sort((a, b) => a.distance_km - b.distance_km)
    .slice(0, limit);
}

export function nearbyLgas(identifier, options = {}) {
  const origin = getLga(identifier, options.state);
  if (!origin || Array.isArray(origin)) return null;
  const radiusKm = options.radiusKm ?? options.radius ?? 50;
  const limit = options.limit ?? 10;
  return lgasData
    .filter((l) => l.slug !== origin.slug && l.lat != null && l.lng != null)
    .map((l) => ({ ...l, distance_km: round(haversineKm(origin.lat, origin.lng, l.lat, l.lng), 2) }))
    .filter((l) => l.distance_km <= radiusKm)
    .sort((a, b) => a.distance_km - b.distance_km)
    .slice(0, limit);
}

export function distanceBetween(from, to) {
  const a = normalizePoint(from);
  const b = normalizePoint(to);
  const km = haversineKm(a.lat, a.lng, b.lat, b.lng);
  const durationMin = Math.round((km / 40) * 60);
  return {
    distance_km: round(km, 2),
    duration_minutes: durationMin,
    duration_text: formatDuration(durationMin),
    from: a,
    to: b,
    source: 'haversine',
  };
}

function normalizePoint(point) {
  if (!point) throw new TypeError('point is required');
  // allow {lat,lng} or LGA/state slug/name
  if (Number.isFinite(Number(point.lat)) && Number.isFinite(Number(point.lng))) {
    return { lat: Number(point.lat), lng: Number(point.lng), name: point.name ?? null };
  }
  if (typeof point === 'string') {
    const asState = getState(point);
    if (asState && asState.lat != null) return { lat: asState.lat, lng: asState.lng, name: asState.name, type: 'nigeria-state' };
    const asLga = getLga(point);
    if (asLga && !Array.isArray(asLga) && asLga.lat != null) return { lat: asLga.lat, lng: asLga.lng, name: asLga.name, state: asLga.state, type: 'nigeria-lga' };

    // Fall back to the global country-states dataset by name.
    const globalMatch = countryStatesData.find((s) => normalize(s.name) === normalize(point));
    if (globalMatch && globalMatch.lat != null && globalMatch.lng != null) {
      return {
        lat: Number(globalMatch.lat),
        lng: Number(globalMatch.lng),
        name: globalMatch.name,
        country_code: globalMatch.country_code,
        type: 'country-state',
      };
    }
  }
  throw new TypeError('point must be {lat,lng} or a known state/LGA/country-state name');
}

function formatDuration(minutes) {
  if (minutes < 60) return `${minutes} mins`;
  const h = Math.floor(minutes / 60);
  const m = minutes % 60;
  return m > 0 ? `${h} hr ${m} mins` : `${h} hr`;
}

export function isWithinNigeria(lat, lng) {
  const la = Number(lat);
  const ln = Number(lng);
  if (!Number.isFinite(la) || !Number.isFinite(ln)) return false;
  return la >= 4.27 && la <= 13.89 && ln >= 2.67 && ln <= 14.68;
}

export function validateCoordinates(lat, lng) {
  const la = Number(lat);
  const ln = Number(lng);
  const valid = Number.isFinite(la) && Number.isFinite(ln) && la >= -90 && la <= 90 && ln >= -180 && ln <= 180;
  const inNigeria = isWithinNigeria(la, ln);
  let nearest_lga = null;
  if (inNigeria) {
    const nearest = nearby({ lat: la, lng: ln, radiusKm: 500, limit: 1, type: 'lga' })[0];
    if (nearest) {
      nearest_lga = {
        name: nearest.name,
        state: nearest.state,
        slug: nearest.slug,
        distance_km: nearest.distance_km,
      };
    }
  }
  return { lat: la, lng: ln, valid, in_nigeria: inNigeria, nearest_lga };
}

// ---- Utilities / metadata ----

export const states = statesData;
export const lgas = lgasData;
export const countries = countriesData;
export const countryStates = countryStatesData;
export const geoZones = GEO_ZONES;

export function all() {
  return {
    states: statesData,
    lgas: lgasData,
    countries: countriesData,
    countryStates: countryStatesData,
    geoZones: GEO_ZONES,
  };
}

export default {
  // data
  states: statesData,
  lgas: lgasData,
  countries: countriesData,
  countryStates: countryStatesData,
  geoZones: GEO_ZONES,
  all,
  // states
  getStates,
  getState,
  resolveState,
  // lgas
  getLgas,
  getLgasByState,
  getLga,
  searchLgas,
  // zones
  getGeoZones,
  getStatesByZone,
  listZoneCodes,
  // countries
  getCountries,
  getCountry,
  resolveCountry,
  searchCountries,
  getCountriesByRegion,
  getCountriesByPhoneCode,
  getCountryStates,
  getCountryState,
  // postal
  lookupPostalCode,
  // geo
  nearby,
  nearbyLgas,
  distanceBetween,
  isWithinNigeria,
  validateCoordinates,
  // helpers
  haversineKm,
  slugify,
};
