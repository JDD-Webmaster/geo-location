const core = require('./index.cjs');

module.exports = {
  countries: core.countries,
  getCountries: core.getCountries,
  getCountry: core.getCountry,
  resolveCountry: core.resolveCountry,
  searchCountries: core.searchCountries,
  getCountriesByRegion: core.getCountriesByRegion,
  getCountriesByPhoneCode: core.getCountriesByPhoneCode,
};
