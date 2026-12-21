import test from 'node:test';
import assert from 'node:assert/strict';
import pkg, {
  states, lgas,
  getStates, getState,
  getLgas, getLgasByState, getLga, searchLgas,
  getGeoZones, getStatesByZone,
  lookupPostalCode,
  nearby, nearbyLgas, distanceBetween, isWithinNigeria, validateCoordinates,
  countries, countryStates,
  getCountries, getCountry, searchCountries,
  getCountriesByPhoneCode, getCountryStates, getCountryState,
} from '../src/index.js';
import { countries as countriesEntry } from '../src/countries.js';
import { countryStates as countryStatesEntry } from '../src/country-states.js';
import { createRequire } from 'module';

const require = createRequire(import.meta.url);

test('data sizes', () => {
  assert.equal(states.length, 37);
  assert.ok(lgas.length >= 700);
  // every state has lgas
  for (const s of states) {
    const list = getLgasByState(s.slug);
    assert.ok(Array.isArray(list) && list.length > 0, `missing lgas for ${s.name}`);
  }
});

test('getState resolves by slug, name, iso', () => {
  const a = getState('lagos');
  const b = getState('Lagos');
  const c = getState('NG-LA');
  assert.equal(a.slug, 'lagos');
  assert.equal(b.slug, 'lagos');
  assert.equal(c.slug, 'lagos');
  assert.equal(getState('nope'), null);
});

test('getStates filters by geo_zone', () => {
  const sw = getStates({ geo_zone: 'SW' });
  assert.equal(sw.length, 6);
  assert.ok(sw.every((s) => s.geo_zone === 'SW'));
  assert.deepEqual(getStates({ geo_zone: 'South West' }).map(s=>s.slug), sw.map(s=>s.slug));
});

test('lga lookups', () => {
  const ikeja = getLga('ikeja', 'lagos');
  assert.equal(ikeja.state_slug, 'lagos');
  const lagosLgas = getLgas({ state: 'Lagos' });
  assert.ok(lagosLgas.length >= 20);
  assert.equal(getLgas({ state: 'NotAState' }).length, 0);
});

test('searchLgas', () => {
  const res = searchLgas('ikeja');
  assert.ok(res.some((l) => l.slug === 'ikeja'));
  assert.equal(searchLgas('i').length, 0); // min 2 chars
});

test('geo zones', () => {
  const zones = getGeoZones();
  assert.equal(zones.length, 6);
  const total = zones.reduce((n, z) => n + z.state_count, 0);
  assert.equal(total, 37);
  const sw = getStatesByZone('south-west');
  assert.equal(sw.length, 6);
  assert.equal(getStatesByZone('xx'), null);
});

test('postal lookup', () => {
  // pick a known one from data
  const sample = lgas.find((l) => l.postal_code && l.postal_code.length >= 5);
  const r = lookupPostalCode(sample.postal_code);
  assert.equal(r.match, 'lga');
  assert.equal(r.lga.slug, sample.slug);
  // prefix fallback
  const r2 = lookupPostalCode('999999');
  assert.equal(r2, null);
});

test('nearby and distance', () => {
  const near = nearby({ lat: 6.45, lng: 3.39, radiusKm: 50, limit: 5 });
  assert.ok(near.length > 0);
  assert.ok(near[0].distance_km <= near[near.length - 1].distance_km);

  const d = distanceBetween('ikeja', 'ibadan-north');
  assert.ok(d.distance_km > 50 && d.distance_km < 200);

  const d2 = distanceBetween({ lat: 6.45, lng: 3.39 }, { lat: 9.07, lng: 7.39 });
  assert.ok(d2.distance_km > 300 && d2.distance_km < 600);
});

test('coordinate validation', () => {
  assert.equal(isWithinNigeria(6.45, 3.39), true);
  assert.equal(isWithinNigeria(51.5, -0.1), false);
  const v = validateCoordinates(6.45, 3.39);
  assert.equal(v.valid, true);
  assert.equal(v.in_nigeria, true);
  assert.ok(v.nearest_lga);
});

test('global countries data', () => {
  assert.equal(countries.length, 250);
  assert.equal(countryStates.length > 5000, true);
  assert.equal(getCountry('NG').iso3, 'NGA');
  assert.equal(getCountry('NGA').iso2, 'NG');
  assert.equal(getCountry('Nigeria').phone_code, '234');
  assert.equal(getCountry('566').iso2, 'NG');
  assert.equal(getCountry('XX'), null);

  assert.equal(searchCountries('Nigeria')[0].iso2, 'NG');
  assert.ok(getCountries({ region: 'Africa' }).length > 40);
  assert.deepEqual(getCountriesByPhoneCode('+234').map((c) => c.iso2), ['NG']);
});

test('country states data', () => {
  const ngStates = getCountryStates('NG');
  assert.equal(ngStates.length, 37);
  assert.equal(ngStates[0].country_code, 'NG');
  assert.equal(getCountryStates('NG', { state_code: 'AB' })[0].name, 'Abia');
  assert.equal(getCountryState('NG', 'abia').state_code, 'AB');
  assert.equal(getCountryState('NG', 'not-real'), null);
  assert.equal(getCountryStates('XX'), null);
});

test('subpath entries', () => {
  assert.equal(countriesEntry.length, 250);
  assert.ok(countryStatesEntry.length > 5000);
});

test('cjs require works', () => {
  const cjs = require('../src/index.cjs');
  assert.equal(cjs.getState('lagos').slug, 'lagos');
  assert.equal(cjs.states.length, 37);
  assert.equal(cjs.getCountry('NG').iso3, 'NGA');
  assert.equal(cjs.getCountryState('NG', 'abia').state_code, 'AB');
});

test('default export', () => {
  assert.equal(pkg.getState('fct').iso_code, 'NG-FC');
  assert.equal(typeof pkg.haversineKm, 'function');
});
