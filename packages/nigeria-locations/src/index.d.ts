export interface Coordinates {
  lat: number;
  lng: number;
}

export interface State {
  name: string;
  slug: string;
  capital: string;
  geo_zone: 'NC' | 'NE' | 'NW' | 'SE' | 'SS' | 'SW';
  geo_zone_full: string;
  lat: number;
  lng: number;
  postal_prefix: string;
  iso_code: string;
  country_code: 'NG';
}

export interface Lga {
  name: string;
  slug: string;
  state: string;
  state_slug: string;
  lat: number;
  lng: number;
  postal_code: string;
  country_code: 'NG';
}

export interface CountryTimezone {
  zoneName: string;
  gmtOffset: number;
  gmtOffsetName: string;
  abbreviation: string;
  tzName: string;
}

export interface Country {
  id: number;
  name: string;
  iso2: string;
  iso3: string;
  numeric_code: string;
  phone_code: string;
  capital: string;
  currency: string;
  currency_name: string;
  currency_symbol: string;
  tld: string;
  native: string;
  region: string;
  region_id: string;
  subregion: string;
  subregion_id: string;
  nationality: string;
  timezones: CountryTimezone[];
  translations: Record<string, string>;
  latitude: number;
  longitude: number;
  emoji: string;
  emojiU: string;
}

export interface CountryState {
  id: number;
  name: string;
  country_id: number;
  country_code: string;
  country_name: string;
  state_code: string;
  type: string | null;
  latitude: number;
  longitude: number;
}

export interface GeoZone {
  zone: State['geo_zone'];
  zone_full: string;
  state_count: number;
  states: State[];
}

export interface PostalLookupResult {
  postal_code: string;
  match: 'lga' | 'state_prefix';
  lga: Lga | null;
  state: State | null;
}

export interface NearbyOptions {
  lat: number;
  lng: number;
  radiusKm?: number;
  /** @deprecated use radiusKm */
  radius?: number;
  limit?: number;
  type?: 'lga' | 'state';
}

export type NearbyResult<T extends State | Lga = Lga> = T & { distance_km: number };

export interface DistanceResult {
  distance_km: number;
  duration_minutes: number;
  duration_text: string;
  from: { lat: number; lng: number; name?: string | null; type?: string; state?: string };
  to: { lat: number; lng: number; name?: string | null; type?: string; state?: string };
  source: 'haversine';
}

export interface CoordinateValidation {
  lat: number;
  lng: number;
  valid: boolean;
  in_nigeria: boolean;
  nearest_lga: { name: string; state: string; slug: string; distance_km: number } | null;
}

export type Point = { lat: number; lng: number; name?: string | null } | string;

export declare const states: State[];
export declare const lgas: Lga[];
export declare const countries: Country[];
export declare const countryStates: CountryState[];
export declare const geoZones: Record<State['geo_zone'], string>;

export declare function all(): {
  states: State[];
  lgas: Lga[];
  countries: Country[];
  countryStates: CountryState[];
  geoZones: typeof geoZones;
};

export declare function getStates(options?: { geo_zone?: string }): State[];
export declare function getState(identifier: string): State | null;
export declare function resolveState(identifier: string): State | null;

export declare function getLgas(options?: { state?: string }): Lga[];
export declare function getLgasByState(stateIdentifier: string): Lga[] | null;
export declare function getLga(identifier: string, stateIdentifier?: string): Lga | Lga[] | null;
export declare function searchLgas(query: string, options?: { state?: string; limit?: number }): Lga[];

export declare function getGeoZones(): GeoZone[];
export declare function getStatesByZone(zone: string): State[] | null;
export declare function listZoneCodes(): Record<string, string>;

export interface CountryQuery {
  region?: string;
  subregion?: string;
  q?: string;
  limit?: number;
}

export interface CountryStateQuery {
  state_code?: string;
  q?: string;
  limit?: number;
}

export declare function getCountries(options?: CountryQuery): Country[];
export declare function getCountry(identifier: string | number): Country | null;
export declare function resolveCountry(identifier: string | number): Country | null;
export declare function searchCountries(query: string, options?: Omit<CountryQuery, 'q'>): Country[];
export declare function getCountriesByRegion(region: string): Country[];
export declare function getCountriesByPhoneCode(phoneCode: string | number): Country[];
export declare function getCountryStates(countryIdentifier: string | number, options?: CountryStateQuery): CountryState[] | null;
export declare function getCountryState(countryIdentifier: string | number, stateIdentifier: string | number): CountryState | null;

export declare function lookupPostalCode(code: string | number): PostalLookupResult | null;

export declare function nearby(options: NearbyOptions & { type?: 'lga' }): NearbyResult<Lga>[];
export declare function nearby(options: NearbyOptions & { type: 'state' }): NearbyResult<State>[];
export declare function nearbyLgas(identifier: string, options?: { state?: string; radiusKm?: number; radius?: number; limit?: number }): NearbyResult<Lga>[] | null;
export declare function distanceBetween(from: Point, to: Point): DistanceResult;
export declare function isWithinNigeria(lat: number, lng: number): boolean;
export declare function validateCoordinates(lat: number, lng: number): CoordinateValidation;

export declare function haversineKm(lat1: number, lng1: number, lat2: number, lng2: number): number;
export declare function slugify(str: string): string;

declare const _default: {
  states: State[];
  lgas: Lga[];
  countries: Country[];
  countryStates: CountryState[];
  geoZones: typeof geoZones;
  all: typeof all;
  getStates: typeof getStates;
  getState: typeof getState;
  resolveState: typeof resolveState;
  getLgas: typeof getLgas;
  getLgasByState: typeof getLgasByState;
  getLga: typeof getLga;
  searchLgas: typeof searchLgas;
  getGeoZones: typeof getGeoZones;
  getStatesByZone: typeof getStatesByZone;
  listZoneCodes: typeof listZoneCodes;
  getCountries: typeof getCountries;
  getCountry: typeof getCountry;
  resolveCountry: typeof resolveCountry;
  searchCountries: typeof searchCountries;
  getCountriesByRegion: typeof getCountriesByRegion;
  getCountriesByPhoneCode: typeof getCountriesByPhoneCode;
  getCountryStates: typeof getCountryStates;
  getCountryState: typeof getCountryState;
  lookupPostalCode: typeof lookupPostalCode;
  nearby: typeof nearby;
  nearbyLgas: typeof nearbyLgas;
  distanceBetween: typeof distanceBetween;
  isWithinNigeria: typeof isWithinNigeria;
  validateCoordinates: typeof validateCoordinates;
  haversineKm: typeof haversineKm;
  slugify: typeof slugify;
};
export default _default;
