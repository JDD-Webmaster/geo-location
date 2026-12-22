import { loadSdk } from './data.js';

const str = { type: 'string' };
const num = { type: 'number' };
const bool = { type: 'boolean' };

export const TOOLS = [
  {
    name: 'get_states',
    description: 'List all 36 Nigerian states + FCT (Abuja). Optionally filter by geopolitical zone code (NC, NE, NW, SE, SS, SW) or full name (e.g. "South West"). Each state includes capital, ISO 3166-2:NG code, centroid lat/lng, postal prefix, and zone.',
    inputSchema: {
      type: 'object',
      properties: { geo_zone: { ...str, description: 'Zone code or full name, e.g. SW or South West' } },
    },
  },
  {
    name: 'get_state',
    description: 'Get one Nigerian state by slug, name, common alias (FCT, Abuja, Akwa-Ibom, Cross-River), or ISO code (NG-LA). Returns capital, zone, coordinates, postal prefix, and LGA count.',
    inputSchema: {
      type: 'object',
      properties: { identifier: { ...str, description: 'e.g. "lagos", "Lagos", "NG-LA", "Abuja"' } },
      required: ['identifier'],
    },
  },
  {
    name: 'get_lgas',
    description: 'List Nigerian Local Government Areas (LGAs). Pass a state to scope the list. Each LGA has centroid lat/lng and a 6-digit NIPOST postal code.',
    inputSchema: {
      type: 'object',
      properties: { state: { ...str, description: 'State slug, name, alias, or ISO code' } },
    },
  },
  {
    name: 'search_lgas',
    description: 'Search LGAs by name substring, optionally within a state. Useful for resolving a town or LGA from an address.',
    inputSchema: {
      type: 'object',
      properties: {
        query: { ...str, description: 'LGA name or partial name, e.g. "Agege"' },
        state: { ...str, description: 'Optional state to restrict results' },
        limit: { ...num, description: 'Max results (default 20, max 100)' },
      },
      required: ['query'],
    },
  },
  {
    name: 'search_locations',
    description: 'Unified fuzzy search across Nigerian states, LGAs, global countries, and global states/provinces. Handles spelling variants such as Akwa-Ibom, Cross-River, FCT and Abuja.',
    inputSchema: {
      type: 'object',
      properties: {
        query: { ...str, description: 'Search term, e.g. "Agege", "Lagos", "100283", "Akwa-Ibom"' },
        type: { ...str, enum: ['all', 'state', 'lga', 'country', 'country_state'] },
        limit: { ...num, description: 'Max results (default 20, max 50)' },
      },
      required: ['query'],
    },
  },
  {
    name: 'lookup_postal_code',
    description: 'Resolve a 6-digit NIPOST Nigerian postal code to its LGA and state. Exact LGA match first; falls back to 3-digit state postal prefix.',
    inputSchema: {
      type: 'object',
      properties: { code: { ...str, description: '6-digit postal code, e.g. "100283"' } },
      required: ['code'],
    },
  },
  {
    name: 'nearby_locations',
    description: 'Find the nearest Nigerian LGAs or states within a radius (km) of a lat/lng point, sorted by distance. Uses local Haversine math; works fully offline.',
    inputSchema: {
      type: 'object',
      properties: {
        lat: num,
        lng: num,
        radius_km: { ...num, description: 'Search radius in km (default 50)' },
        limit: { ...num, description: 'Max results (default 10)' },
        type: { ...str, enum: ['lga', 'state'], description: 'Default lga' },
      },
      required: ['lat', 'lng'],
    },
  },
  {
    name: 'get_geo_zones',
    description: 'List Nigeria\'s 6 geopolitical zones (NC, NE, NW, SE, SS, SW) with their grouped states and state counts. Optionally filter to one zone.',
    inputSchema: {
      type: 'object',
      properties: { zone: { ...str, description: 'Optional zone code or full name' } },
    },
  },
  {
    name: 'get_countries',
    description: 'List or search global countries (250) with ISO2/ISO3 codes, phone codes, currency, capital, region, timezones, and coordinates.',
    inputSchema: {
      type: 'object',
      properties: {
        q: str,
        region: str,
        subregion: str,
        limit: num,
      },
    },
  },
  {
    name: 'get_country',
    description: 'Get one country by ISO2 (NG), ISO3 (NGA), numeric code (566), or name (Nigeria).',
    inputSchema: {
      type: 'object',
      properties: { identifier: { ...str, description: 'e.g. "NG", "NGA", 566, "Nigeria"' } },
      required: ['identifier'],
    },
  },
  {
    name: 'get_country_states',
    description: 'List states/provinces (5,084 worldwide) for a country, optionally filtered by name or state code.',
    inputSchema: {
      type: 'object',
      properties: {
        country: { ...str, description: 'Country ISO2, ISO3, numeric code, or name' },
        q: str,
        state_code: str,
        limit: num,
      },
      required: ['country'],
    },
  },
  {
    name: 'distance_between',
    description: 'Calculate straight-line Haversine distance (km) and rough travel duration between two coordinates or named Nigerian locations (state/LGA slugs or names).',
    inputSchema: {
      type: 'object',
      properties: {
        from: { ...str, description: 'Coordinates as "lat,lng" or a Nigerian state/LGA name or slug' },
        to: { ...str, description: 'Coordinates as "lat,lng" or a Nigerian state/LGA name or slug' },
      },
      required: ['from', 'to'],
    },
  },
  {
    name: 'validate_nigeria_coordinates',
    description: 'Check if lat/lng are valid coordinates inside Nigeria and return the nearest LGA with distance in km.',
    inputSchema: {
      type: 'object',
      properties: { lat: num, lng: num },
      required: ['lat', 'lng'],
    },
  },
];

function normalize(value) {
  return String(value ?? '')
    .toLowerCase()
    .trim()
    .replace(/[_\-]+/g, ' ')
    .replace(/\s+/g, ' ');
}

const ALIASES = {
  'akwa ibom': 'akwa ibom',
  'akwa-ibom': 'akwa ibom',
  'akwaibom': 'akwa ibom',
  'cross river': 'cross river',
  'cross-river': 'cross river',
  'crossriver': 'cross river',
  'abuja': 'fct',
  'federal capital territory': 'fct',
  'federal capital territory abuja': 'fct',
  'fct abuja': 'fct',
};

function canonical(value) {
  const n = normalize(value);
  return ALIASES[n] ?? n;
}

function resolvePoint(sdk, input) {
  if (typeof input === 'string' && input.includes(',')) {
    const [lat, lng] = input.split(',').map((p) => Number(p.trim()));
    if (Number.isFinite(lat) && Number.isFinite(lng)) return { lat, lng };
  }
  if (typeof input === 'object' && input !== null) {
    const lat = Number(input.lat);
    const lng = Number(input.lng);
    if (Number.isFinite(lat) && Number.isFinite(lng)) return { lat, lng };
  }
  const key = canonical(input);
  const state = sdk.getState(key);
  if (state) return { lat: state.lat, lng: state.lng };
  const lga = sdk.lgas.find((l) => normalize(l.name) === key || normalize(l.slug) === key);
  if (lga) return { lat: lga.lat, lng: lga.lng };
  return null;
}

function score(sdk, terms, ...fields) {
  let best = 0;
  for (const field of fields) {
    if (!field) continue;
    const value = normalize(field);
    for (const term of terms) {
      if (value === term) best = Math.max(best, 100);
      else if (value.startsWith(term)) best = Math.max(best, 80);
      else if (value.includes(term)) best = Math.max(best, 60);
    }
  }
  return best;
}

export async function callTool(name, args = {}) {
  const sdk = await loadSdk();

  switch (name) {
    case 'get_states':
      return sdk.getStates(args.geo_zone ? { geo_zone: args.geo_zone } : undefined);

    case 'get_state': {
      const state = sdk.getState(args.identifier) ?? sdk.getState(canonical(args.identifier));
      if (!state) throw new Error(`State not found: ${args.identifier}`);
      return state;
    }

    case 'get_lgas':
      return args.state ? (sdk.getLgasByState(args.state) ?? []) : sdk.getLgas();

    case 'search_lgas':
      return sdk.searchLgas(args.query, {
        state: args.state,
        limit: Math.min(Math.max(Number(args.limit ?? 20), 1), 100),
      });

    case 'search_locations': {
      const query = String(args.query ?? '').trim();
      if (query.length < 2) throw new Error('query must be at least 2 characters');
      const type = args.type ?? 'all';
      const limit = Math.min(Math.max(Number(args.limit ?? 20), 1), 50);
      const terms = [...new Set([normalize(query), canonical(query)])];
      const priority = { state: 4, lga: 3, country: 2, country_state: 1 };
      const results = [];
      const add = (t, item, name, code, parent, coords) => {
        const s = score(sdk, terms, name, code);
        if (s > 0) results.push({ type: t, name, code, parent, coordinates: coords, score: s, item });
      };

      if (type === 'all' || type === 'state') {
        for (const st of sdk.states) add('state', st, st.name, st.iso_code, 'Nigeria', { lat: st.lat, lng: st.lng });
      }
      if (type === 'all' || type === 'lga') {
        for (const l of sdk.lgas) {
          if (score(sdk, terms, l.name, l.slug, l.postal_code) > 0) {
            add('lga', l, l.name, l.postal_code, l.state, { lat: l.lat, lng: l.lng });
          }
        }
      }
      if (type === 'all' || type === 'country') {
        for (const c of sdk.countries) {
          if (score(sdk, terms, c.name, c.iso2, c.iso3, c.capital) > 0) {
            add('country', c, c.name, c.iso2, c.region, { lat: c.latitude, lng: c.longitude });
          }
        }
      }
      if (type === 'all' || type === 'country_state') {
        for (const cs of sdk.countryStates) {
          if (score(sdk, terms, cs.name, cs.state_code) > 0) {
            add('country_state', cs, cs.name, cs.state_code, cs.country_name, { lat: cs.latitude, lng: cs.longitude });
          }
        }
      }
      results.sort((a, b) => (b.score - a.score) || (priority[b.type] - priority[a.type]) || a.name.localeCompare(b.name));
      return results.slice(0, limit);
    }

    case 'lookup_postal_code': {
      const result = sdk.lookupPostalCode(args.code);
      if (!result) throw new Error(`Postal code not found: ${args.code}`);
      return result;
    }

    case 'nearby_locations': {
      const lat = Number(args.lat);
      const lng = Number(args.lng);
      if (!Number.isFinite(lat) || !Number.isFinite(lng)) throw new Error('lat and lng must be valid numbers');
      return sdk.nearby({
        lat,
        lng,
        radiusKm: Number(args.radius_km ?? 50),
        limit: Number(args.limit ?? 10),
        type: args.type ?? 'lga',
      });
    }

    case 'get_geo_zones': {
      const zones = sdk.getGeoZones();
      if (!args.zone) return zones;
      const key = normalize(args.zone);
      return zones.filter((z) => normalize(z.zone) === key || normalize(z.zone_full) === key);
    }

    case 'get_countries':
      return sdk.getCountries(args);

    case 'get_country': {
      const country = sdk.getCountry(args.identifier);
      if (!country) throw new Error(`Country not found: ${args.identifier}`);
      return country;
    }

    case 'get_country_states': {
      const result = sdk.getCountryStates(args.country, {
        q: args.q,
        state_code: args.state_code,
        limit: args.limit,
      });
      if (!result) throw new Error(`Country not found: ${args.country}`);
      return result;
    }

    case 'distance_between': {
      const from = resolvePoint(sdk, args.from);
      const to = resolvePoint(sdk, args.to);
      if (!from || !to) throw new Error('Both from and to must be coordinates ("lat,lng") or a known Nigerian state/LGA');
      return sdk.distanceBetween(from, to);
    }

    case 'validate_nigeria_coordinates':
      return sdk.validateCoordinates(Number(args.lat), Number(args.lng));

    default:
      throw new Error(`Unknown tool: ${name}`);
  }
}
