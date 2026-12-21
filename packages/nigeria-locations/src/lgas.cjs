const core = require('./index.cjs');

module.exports = {
  lgas: core.lgas,
  getLgas: core.getLgas,
  getLgasByState: core.getLgasByState,
  getLga: core.getLga,
  searchLgas: core.searchLgas,
  nearbyLgas: core.nearbyLgas,
};
