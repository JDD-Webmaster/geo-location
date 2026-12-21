const core = require('./index.cjs');

module.exports = {
  states: core.states,
  getStates: core.getStates,
  getState: core.getState,
  resolveState: core.resolveState,
  getStatesByZone: core.getStatesByZone,
  getGeoZones: core.getGeoZones,
  listZoneCodes: core.listZoneCodes,
};
