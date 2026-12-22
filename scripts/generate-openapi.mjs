#!/usr/bin/env node
/**
 * Generates public/openapi.json with typed response schemas for every endpoint.
 * Run: node scripts/generate-openapi.mjs
 */
import { writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const out = resolve(root, 'public/openapi.json');

const ref = (name) => ({ $ref: `#/components/schemas/${name}` });
const json = (schema) => ({
  'application/json': { schema },
});
const ok = (dataSchema, description = 'Success') => ({
  200: {
    description,
    content: json(dataSchema),
  },
  404: { description: 'Not found', content: json(ref('ErrorResponse')) },
  422: { description: 'Validation error', content: json(ref('ErrorResponse')) },
});
const envelope = (dataSchema, description) => ({
  allOf: [ref('SuccessEnvelope'), { properties: { data: dataSchema } }],
  description,
});

const param = (name, where, schema, description, required = false) => ({
  name,
  in: where,
  required,
  description,
  schema,
});
const pathParam = (name, description, example) =>
  param(name, 'path', { type: 'string' }, description, true);
const latParam = (name = 'lat') =>
  param(name, 'query', { type: 'number', format: 'double' }, 'Latitude', true);
const lngParam = (name = 'lng') =>
  param(name, 'query', { type: 'number', format: 'double' }, 'Longitude', true);

const operation = (operationId, tags, summary, description, parameters, responses, requestBody) => ({
  operationId,
  tags,
  summary,
  description,
  security: [],
  ...(parameters?.length ? { parameters } : {}),
  ...(requestBody ? { requestBody } : {}),
  responses,
});

const schemas = {
  Coordinates: {
    type: 'object',
    required: ['lat', 'lng'],
    properties: {
      lat: { type: 'number', format: 'double', example: 6.5244 },
      lng: { type: 'number', format: 'double', example: 3.3792 },
    },
  },
  GeoZoneCode: { type: 'string', enum: ['NC', 'NE', 'NW', 'SE', 'SS', 'SW'] },
  State: {
    type: 'object',
    description: 'Nigerian state or Federal Capital Territory with full administrative and geo data.',
    required: ['id', 'name', 'slug', 'capital', 'geo_zone', 'geo_zone_full', 'iso_code', 'country_code', 'coordinates', 'postal_prefix', 'lga_count'],
    properties: {
      id: { type: 'integer', example: 25 },
      name: { type: 'string', example: 'Lagos' },
      slug: { type: 'string', example: 'lagos' },
      capital: { type: 'string', example: 'Ikeja' },
      geo_zone: ref('GeoZoneCode'),
      geo_zone_full: { type: 'string', example: 'South West' },
      iso_code: { type: 'string', example: 'NG-LA' },
      country_code: { type: 'string', example: 'NG' },
      coordinates: ref('Coordinates'),
      postal_prefix: { type: 'string', example: '100' },
      lga_count: { type: 'integer', example: 20 },
      distance_km: { type: 'number', description: 'Present only on /nearby?type=state' },
    },
  },
  Lga: {
    type: 'object',
    description: 'Nigerian Local Government Area with centroid coordinates and NIPOST postal code.',
    required: ['id', 'name', 'slug', 'state', 'state_slug', 'country_code', 'coordinates', 'postal_code'],
    properties: {
      id: { type: 'integer', example: 500 },
      name: { type: 'string', example: 'Agege' },
      slug: { type: 'string', example: 'agege' },
      state: { type: 'string', example: 'Lagos' },
      state_slug: { type: 'string', example: 'lagos' },
      country_code: { type: 'string', example: 'NG' },
      coordinates: ref('Coordinates'),
      postal_code: { type: 'string', example: '100283' },
      distance_km: { type: 'number', description: 'Present only on proximity endpoints' },
      state_detail: ref('State'),
    },
  },
  GeoZone: {
    type: 'object',
    properties: {
      zone: ref('GeoZoneCode'),
      zone_full: { type: 'string', example: 'South West' },
      state_count: { type: 'integer', example: 6 },
      states: { type: 'array', items: ref('State') },
    },
  },
  CountryTimezone: {
    type: 'object',
    properties: {
      zoneName: { type: 'string', example: 'Africa/Lagos' },
      gmtOffset: { type: 'integer' },
      gmtOffsetName: { type: 'string' },
      abbreviation: { type: 'string' },
      tzName: { type: 'string' },
    },
  },
  Country: {
    type: 'object',
    description: 'Country metadata from the Countries States Cities Database (ODbL v1.0).',
    required: ['id', 'name', 'iso2', 'iso3', 'numeric_code', 'phone_code', 'capital', 'currency'],
    properties: {
      id: { type: 'integer' },
      name: { type: 'string', example: 'Nigeria' },
      iso2: { type: 'string', example: 'NG' },
      iso3: { type: 'string', example: 'NGA' },
      numeric_code: { type: 'string', example: '566' },
      phone_code: { type: 'string', example: '234' },
      capital: { type: 'string', example: 'Abuja' },
      currency: { type: 'string', example: 'NGN' },
      currency_name: { type: 'string' },
      currency_symbol: { type: 'string' },
      tld: { type: 'string' },
      native: { type: 'string' },
      region: { type: 'string', example: 'Africa' },
      subregion: { type: 'string', example: 'Western Africa' },
      nationality: { type: 'string' },
      timezones: { type: 'array', items: ref('CountryTimezone') },
      translations: { type: 'object', additionalProperties: { type: 'string' } },
      coordinates: ref('Coordinates'),
      emoji: { type: 'string', example: '🇳🇬' },
      emojiU: { type: 'string' },
      state_count: { type: 'integer' },
    },
  },
  CountryState: {
    type: 'object',
    description: 'Global state/province/region record (distinct from the Nigeria-specific /states dataset).',
    properties: {
      id: { type: 'integer' },
      name: { type: 'string' },
      state_code: { type: 'string', example: 'AB' },
      type: { type: 'string', nullable: true },
      country: { type: 'string', example: 'Nigeria' },
      country_code: { type: 'string', example: 'NG' },
      coordinates: ref('Coordinates'),
    },
  },
  PostalLookup: {
    type: 'object',
    properties: {
      postal_code: { type: 'string', example: '100283' },
      lga: { oneOf: [ref('Lga'), { type: 'null' }] },
      state: ref('State'),
      note: { type: 'string', description: 'Present when only the state prefix matched' },
    },
  },
  Bounds: {
    type: 'object',
    properties: {
      state: { type: 'string' },
      lga: { type: 'string' },
      south: { type: 'number' },
      north: { type: 'number' },
      west: { type: 'number' },
      east: { type: 'number' },
      center: ref('Coordinates'),
      source: { type: 'string', example: 'nominatim' },
    },
  },
  ReverseGeocode: {
    type: 'object',
    properties: {
      full_address: { type: 'string', example: 'Allen Avenue, Ikeja, Lagos, Nigeria' },
      coordinates: ref('Coordinates'),
      address_parts: {
        type: 'object',
        additionalProperties: { type: 'string' },
        properties: {
          road: { type: 'string' },
          suburb: { type: 'string' },
          city: { type: 'string' },
          postcode: { type: 'string' },
        },
      },
      lga: { type: 'object' },
      state: { type: 'object' },
      source: { type: 'string', enum: ['nominatim+local', 'local-fallback'] },
    },
  },
  GeocodeSearchResult: {
    type: 'object',
    properties: {
      display_name: { type: 'string' },
      short_name: { type: 'string' },
      coordinates: ref('Coordinates'),
      address_parts: { type: 'object', additionalProperties: { type: 'string' } },
      lga: { type: 'object', nullable: true },
      state: { type: 'object', nullable: true },
    },
  },
  Route: {
    type: 'object',
    properties: {
      distance_km: { type: 'number' },
      duration_minutes: { type: 'number' },
      duration_text: { type: 'string' },
      profile: { type: 'string', enum: ['driving', 'walking', 'cycling'] },
      polyline: { type: 'array', items: { type: 'array', items: { type: 'number' } } },
      steps: {
        type: 'array',
        items: {
          type: 'object',
          properties: {
            instruction: { type: 'string' },
            name: { type: 'string' },
            distance_km: { type: 'number' },
            duration_min: { type: 'number' },
          },
        },
      },
      source: { type: 'string', enum: ['osrm', 'haversine'] },
    },
  },
  Distance: {
    type: 'object',
    properties: {
      distance_km: { type: 'number' },
      duration_minutes: { type: 'number' },
      duration_text: { type: 'string' },
      note: { type: 'string' },
      source: { type: 'string', enum: ['haversine'] },
    },
  },
  CoordinateValidation: {
    type: 'object',
    properties: {
      lat: { type: 'number' },
      lng: { type: 'number' },
      valid: { type: 'boolean' },
      in_nigeria: { type: 'boolean' },
      nearest_lga: {
        type: 'object',
        nullable: true,
        properties: {
          name: { type: 'string' },
          state: { type: 'string' },
          slug: { type: 'string' },
          distance_km: { type: 'number' },
        },
      },
    },
  },
  SearchResult: {
    type: 'object',
    properties: {
      type: { type: 'string', enum: ['state', 'lga', 'country', 'country_state'] },
      name: { type: 'string' },
      slug: { type: 'string', nullable: true },
      code: { type: 'string', nullable: true },
      parent: { type: 'string', nullable: true },
      coordinates: ref('Coordinates'),
      postal_code: { type: 'string', nullable: true },
      score: { type: 'integer', description: 'Higher is a better match' },
      item: {},
    },
  },
  ApiMeta: {
    type: 'object',
    description: 'Machine-readable capability, coverage, and discovery manifest.',
    properties: {
      name: { type: 'string' },
      version: { type: 'string' },
      base_url: { type: 'string' },
      authentication: { type: 'string' },
      coverage: { type: 'object' },
      endpoints: { type: 'array', items: { type: 'string' } },
      machine_readable: { type: 'object' },
      datasets: { type: 'object' },
      data_sources: { type: 'object' },
      license: { type: 'object' },
    },
  },
  SuccessEnvelope: {
    type: 'object',
    required: ['status', 'data'],
    properties: {
      status: { type: 'string', enum: ['success'] },
      data: {},
      meta: { type: 'object' },
    },
  },
  ErrorResponse: {
    type: 'object',
    required: ['status', 'message'],
    properties: {
      status: { type: 'string', enum: ['error'] },
      message: { type: 'string', example: 'State not found' },
    },
  },
};

const listOf = (name, description) => ({
  type: 'array',
  description,
  items: ref(name),
});

const paths = {
  '/search': {
    get: operation(
      'searchLocations',
      ['Search'],
      'Unified location search',
      'Fuzzy search across Nigerian states, LGAs, countries, and global states/provinces. Handles common spelling variants such as "Akwa-Ibom", "Cross-River", and "FCT".',
      [
        param('q', 'query', { type: 'string', minLength: 2 }, 'Search term', true),
        param('type', 'query', { type: 'string', enum: ['all', 'state', 'lga', 'country', 'country_state'], default: 'all' }, 'Restrict result type'),
        param('limit', 'query', { type: 'integer', minimum: 1, maximum: 50, default: 20 }, 'Max results'),
      ],
      ok(envelope(listOf('SearchResult', 'Ranked matches'), 'Ranked cross-dataset matches'))
    ),
  },
  '/meta': {
    get: operation(
      'getApiMeta',
      ['Discovery'],
      'API capability and dataset manifest',
      'Machine-readable coverage counts, dataset links, data sources, licenses, and AI/agent discovery URLs.',
      [],
      { 200: { description: 'Success', content: json(envelope(ref('ApiMeta'), 'API metadata')) } }
    ),
  },
  '/countries': {
    get: operation(
      'listCountries',
      ['Global data'],
      'All 250 countries',
      'Countries with ISO codes, currency, phone code, timezone, translations, and emoji.',
      [
        param('region', 'query', { type: 'string' }, 'e.g. Africa'),
        param('subregion', 'query', { type: 'string' }, 'e.g. Western Africa'),
        param('q', 'query', { type: 'string' }, 'Name, ISO, capital, currency, or phone code (min 2 chars)'),
        param('limit', 'query', { type: 'integer', minimum: 1, maximum: 250, default: 250 }, 'Max results'),
      ],
      ok(envelope(listOf('Country', 'Matching countries'), 'Matching countries'))
    ),
  },
  '/countries/{code}': {
    get: operation(
      'getCountry',
      ['Global data'],
      'Country detail',
      'Lookup by ISO2, ISO3, numeric code, or name. Case-insensitive.',
      [pathParam('code', 'ISO2, ISO3, numeric code, or country name', 'NG')],
      ok(envelope(ref('Country'), 'Country detail'))
    ),
  },
  '/countries/{code}/states': {
    get: operation(
      'listCountryStates',
      ['Global data'],
      'Global states/provinces for a country',
      'Distinct from /states, which is the richer Nigeria-specific dataset with LGAs and geo zones.',
      [
        pathParam('code', 'Country code or name', 'NG'),
        param('state_code', 'query', { type: 'string' }, 'Exact code, e.g. AB'),
        param('q', 'query', { type: 'string' }, 'Name or code (min 2 chars)'),
        param('limit', 'query', { type: 'integer', minimum: 1, maximum: 5000, default: 5000 }, 'Max results'),
      ],
      ok(envelope(listOf('CountryState', 'States/provinces'), 'States/provinces'))
    ),
  },
  '/countries/{code}/states/{state}': {
    get: operation(
      'getCountryState',
      ['Global data'],
      'One global state/province by code or name',
      '',
      [pathParam('code', 'Country code or name', 'NG'), pathParam('state', 'State code or name', 'abia')],
      ok(envelope(ref('CountryState'), 'State/province detail'))
    ),
  },
  '/states': {
    get: operation(
      'listStates',
      ['Nigeria administrative data'],
      'All 37 Nigerian states + FCT',
      'Full administrative and geo data, optionally filtered by geopolitical zone.',
      [param('geo_zone', 'query', { type: 'string' }, 'Filter: NC, NE, NW, SE, SS, SW or full zone name')],
      ok(envelope(listOf('State', 'Nigerian states'), 'Nigerian states'))
    ),
  },
  '/states/{slug}': {
    get: operation(
      'getState',
      ['Nigeria administrative data'],
      'Single state by slug, name, or ISO code',
      'Accepts slug (lagos), name (Lagos), common spelling variants, or ISO 3166-2:NG code (NG-LA). Case-insensitive.',
      [pathParam('slug', 'State slug, name, alias, or ISO code', 'lagos')],
      ok(envelope(ref('State'), 'State detail'))
    ),
  },
  '/states/{slug}/lgas': {
    get: operation(
      'listLgasByState',
      ['Nigeria administrative data'],
      'All LGAs for a state',
      'Ordered alphabetically. Includes state summary in meta.',
      [pathParam('slug', 'State slug, name, alias, or ISO code', 'rivers')],
      ok(
        envelope(listOf('Lga', 'LGAs in the state'), 'LGAs in the state'),
        'Success'
      )
    ),
  },
  '/states/{slug}/bounds': {
    get: operation(
      'getStateBounds',
      ['Maps & bounds'],
      'State bounding box + center',
      'Geographic bounding box and center point for map camera fly-to.',
      [pathParam('slug', 'State slug, name, alias, or ISO code', 'lagos')],
      ok(envelope(ref('Bounds'), 'Bounding box'))
    ),
  },
  '/lgas': {
    get: operation(
      'listLgas',
      ['Nigeria administrative data'],
      'All 764 LGAs',
      'Every LGA with centroid coordinates and NIPOST postal code.',
      [param('state', 'query', { type: 'string' }, 'Filter by state slug, name, or alias')],
      ok(envelope(listOf('Lga', 'Nigerian LGAs'), 'Nigerian LGAs'))
    ),
  },
  '/lgas/search': {
    get: operation(
      'searchLgas',
      ['Nigeria administrative data'],
      'Fuzzy LGA name search',
      '',
      [
        param('q', 'query', { type: 'string', minLength: 2 }, 'Search term', true),
        param('state', 'query', { type: 'string' }, 'Scope to one state'),
      ],
      ok(envelope(listOf('Lga', 'Matching LGAs'), 'Matching LGAs'))
    ),
  },
  '/lgas/{slug}/bounds': {
    get: operation(
      'getLgaBounds',
      ['Maps & bounds'],
      'LGA bounding box + center',
      'Approximate bounding box around LGA centroid. Purely local, no external call.',
      [pathParam('slug', 'LGA slug or name', 'ikeja')],
      ok(envelope(ref('Bounds'), 'Bounding box'))
    ),
  },
  '/lgas/{slug}/nearby-lgas': {
    get: operation(
      'getNearbyLgas',
      ['Proximity'],
      'LGAs surrounding a given LGA',
      '',
      [
        pathParam('slug', 'LGA slug or name', 'ikeja'),
        param('radius', 'query', { type: 'number', default: 50, maximum: 500 }, 'Radius in km'),
        param('limit', 'query', { type: 'integer', default: 10, maximum: 50 }, 'Max results'),
      ],
      ok(envelope({ type: 'array', items: { allOf: [ref('Lga'), { properties: { distance_km: { type: 'number' } } }] } }, 'Nearby LGAs'))
    ),
  },
  '/geo-zones': {
    get: operation(
      'listGeoZones',
      ['Nigeria administrative data'],
      'All 6 geopolitical zones with states grouped',
      '',
      [],
      ok(envelope(listOf('GeoZone', 'Geopolitical zones'), 'Geopolitical zones'))
    ),
  },
  '/geo-zones/{zone}/states': {
    get: operation(
      'listStatesByGeoZone',
      ['Nigeria administrative data'],
      'States in a geopolitical zone',
      'Accepts short form (SW) or full name (South West).',
      [pathParam('zone', 'Zone code or full name', 'SW')],
      ok(envelope(listOf('State', 'States in zone'), 'States in zone'))
    ),
  },
  '/postal-codes/lookup': {
    get: operation(
      'lookupPostalCode',
      ['Postal codes'],
      'Reverse postal code lookup',
      'NIPOST code -> state + LGA. Exact LGA match first, then state-level 3-digit prefix.',
      [param('code', 'query', { type: 'string', minLength: 3, maxLength: 10 }, 'NIPOST postal code', true)],
      ok(envelope(ref('PostalLookup'), 'Postal lookup result'))
    ),
  },
  '/nearby': {
    get: operation(
      'findNearby',
      ['Proximity'],
      'LGAs or states within a radius (Haversine)',
      '100% local database query — no external API call.',
      [
        latParam(),
        lngParam(),
        param('radius', 'query', { type: 'number', default: 100, maximum: 500 }, 'Radius in km'),
        param('limit', 'query', { type: 'integer', default: 10, maximum: 50 }, 'Max results'),
        param('type', 'query', { type: 'string', enum: ['lga', 'state'], default: 'lga' }, 'Result type'),
      ],
      ok(envelope({ type: 'array', items: { oneOf: [ref('Lga'), ref('State')] } }, 'Nearby locations sorted by distance'))
    ),
  },
  '/geocode/reverse': {
    get: operation(
      'reverseGeocode',
      ['Geocoding'],
      'Reverse geocode: lat/lng -> address + LGA + state',
      'Calls Nominatim (OpenStreetMap), enriches with local LGA/state. Cached 24h. Falls back to local DB if Nominatim is unavailable.',
      [latParam(), lngParam()],
      ok(envelope(ref('ReverseGeocode'), 'Reverse geocode result'))
    ),
  },
  '/geocode/search': {
    get: operation(
      'forwardGeocode',
      ['Geocoding'],
      'Address autocomplete / forward geocode',
      'Queries Nominatim constrained to Nigeria. Cached 1h.',
      [
        param('q', 'query', { type: 'string', minLength: 3 }, 'Address or place query', true),
        param('limit', 'query', { type: 'integer', default: 8, maximum: 10 }, 'Max results'),
      ],
      ok(envelope(listOf('GeocodeSearchResult', 'Matching places'), 'Matching places'))
    ),
  },
  '/geocode/batch': {
    post: operation(
      'batchReverseGeocode',
      ['Geocoding'],
      'Batch reverse geocode (up to 20 coordinates)',
      'Local database only (pure Haversine match, no external API calls).',
      [],
      ok(envelope({ type: 'array', items: { type: 'object' } }, 'Nearest LGA/state for each point')),
      {
        required: true,
        content: json({
          type: 'object',
          required: ['points'],
          properties: {
            points: {
              type: 'array',
              maxItems: 20,
              items: ref('Coordinates'),
            },
          },
        }),
      }
    ),
  },
  '/geocode/validate': {
    get: operation(
      'validateCoordinates',
      ['Geocoding'],
      'Check if coordinates are inside Nigeria',
      'Returns nearest LGA when inside the Nigerian bounding box.',
      [latParam(), lngParam()],
      ok(envelope(ref('CoordinateValidation'), 'Validation result'))
    ),
  },
  '/route': {
    get: operation(
      'getRoute',
      ['Routing & distance'],
      'Road route between two coordinates',
      'Powered by OSRM. Returns Leaflet-ready polyline, distance, duration, and turn-by-turn steps. Falls back to Haversine if OSRM is unavailable. Cached 30min.',
      [
        latParam('from_lat'),
        lngParam('from_lng'),
        latParam('to_lat'),
        lngParam('to_lng'),
        param('profile', 'query', { type: 'string', enum: ['driving', 'walking', 'cycling'], default: 'driving' }, 'Travel profile'),
      ],
      ok(envelope(ref('Route'), 'Route result'))
    ),
  },
  '/route/lgas': {
    get: operation(
      'getRouteBetweenLgas',
      ['Routing & distance'],
      'Road route between two LGAs by slug',
      '',
      [
        param('from', 'query', { type: 'string' }, 'Origin LGA slug', true),
        param('to', 'query', { type: 'string' }, 'Destination LGA slug', true),
        param('profile', 'query', { type: 'string', enum: ['driving', 'walking', 'cycling'], default: 'driving' }, 'Travel profile'),
      ],
      ok(envelope(ref('Route'), 'Route result'))
    ),
  },
  '/distance': {
    get: operation(
      'getDistance',
      ['Routing & distance'],
      'Straight-line Haversine distance',
      'Instant, no external API. Includes rough duration estimate at 40 km/h.',
      [latParam('from_lat'), lngParam('from_lng'), latParam('to_lat'), lngParam('to_lng')],
      ok(envelope(ref('Distance'), 'Distance result'))
    ),
  },
  '/distance/matrix': {
    post: operation(
      'getDistanceMatrix',
      ['Routing & distance'],
      'Many origins x many destinations distance table',
      'Up to 10 origins x 10 destinations = 100 pairs, sorted by distance.',
      [],
      ok(envelope({ type: 'array', items: { type: 'object' } }, 'Sorted distance pairs')),
      {
        required: true,
        content: json({
          type: 'object',
          required: ['origins', 'destinations'],
          properties: {
            origins: {
              type: 'array',
              maxItems: 10,
              items: {
                type: 'object',
                required: ['lat', 'lng'],
                properties: { ...ref('Coordinates').properties, label: { type: 'string' } },
              },
            },
            destinations: {
              type: 'array',
              maxItems: 10,
              items: {
                type: 'object',
                required: ['lat', 'lng'],
                properties: { ...ref('Coordinates').properties, label: { type: 'string' } },
              },
            },
          },
        }),
      }
    ),
  },
};

const spec = {
  openapi: '3.0.3',
  info: {
    title: 'Nigeria Locations API',
    description:
      'Free, open HTTP API for Nigerian geographic data (37 states + FCT, 764 LGAs, NIPOST postal codes, coordinates, geo zones), 250 global countries and 5,084 global states/provinces, geocoding, routing, and distance calculations. No API key, no registration, no rate limits. Every response uses a consistent JSON envelope: { status, data, meta }. CORS is fully open. Also available as an offline JS/TS SDK: @uselodger/nigeria-locations, and as an MCP server: @uselodger/nigeria-mcp.',
    version: '1.1.0',
    contact: { name: 'Nigeria Locations API', url: 'https://nigeria.jamiuadewaleyusuf.com' },
    license: {
      name: 'MIT (code); ODbL-1.0 (bundled geographic data)',
      url: 'https://github.com/JDD-Webmaster/geo-location/blob/main/LICENSE',
    },
  },
  servers: [{ url: 'https://nigeria.jamiuadewaleyusuf.com/api/v1', description: 'Production' }],
  tags: [
    { name: 'Nigeria administrative data', description: 'States, LGAs, and geopolitical zones.' },
    { name: 'Global data', description: 'Countries and global states/provinces.' },
    { name: 'Search', description: 'Unified fuzzy search across all datasets.' },
    { name: 'Postal codes', description: 'NIPOST postal code reverse lookup.' },
    { name: 'Proximity', description: 'Haversine radius and nearest-location queries.' },
    { name: 'Maps & bounds', description: 'Bounding boxes for map camera positioning.' },
    { name: 'Geocoding', description: 'Forward/reverse geocoding via Nominatim with local fallbacks.' },
    { name: 'Routing & distance', description: 'OSRM road routes and local Haversine distances.' },
    { name: 'Discovery', description: 'Machine-readable capability and coverage metadata.' },
  ],
  externalDocs: {
    description: 'Full documentation, llms.txt, and SDK guides',
    url: 'https://jdd-webmaster.github.io/geo-location/',
  },
  components: { schemas },
  paths,
};

writeFileSync(out, JSON.stringify(spec, null, 2) + '\n');
console.log(`Wrote ${out} (${Object.keys(paths).length} paths, ${Object.keys(schemas).length} schemas)`);
