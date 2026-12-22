/**
 * Loads the offline @uselodger/nigeria-locations SDK.
 * Supports running directly from this monorepo (no node_modules install)
 * as well as from an npm-installed package.
 */
let cache = null;

export async function loadSdk() {
  if (cache) return cache;

  try {
    cache = await import('@uselodger/nigeria-locations');
    return cache;
  } catch (error) {
    if (error?.code !== 'ERR_MODULE_NOT_FOUND') throw error;
  }

  cache = await import('../../nigeria-locations/src/index.js');
  return cache;
}
