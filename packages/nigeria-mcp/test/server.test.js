import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';
import { TOOLS, callTool } from '../src/tools.js';
import { handleMessage } from '../src/server.js';

const cli = resolve(dirname(fileURLToPath(import.meta.url)), '../src/cli.js');

function startClient() {
  const child = spawn(process.execPath, [cli], { stdio: ['pipe', 'pipe', 'pipe'] });
  let buffer = '';
  const pending = new Map();

  child.stdout.setEncoding('utf8');
  child.stdout.on('data', (chunk) => {
    buffer += chunk;
    let index;
    while ((index = buffer.indexOf('\n')) !== -1) {
      const line = buffer.slice(0, index).trim();
      buffer = buffer.slice(index + 1);
      if (!line) continue;
      const message = JSON.parse(line);
      const resolvePending = pending.get(message.id);
      if (resolvePending) {
        pending.delete(message.id);
        resolvePending(message);
      }
    }
  });

  let id = 0;
  return {
    request(method, params = {}) {
      const currentId = ++id;
      return new Promise((resolve, reject) => {
        const timer = setTimeout(() => {
          pending.delete(currentId);
          reject(new Error(`Timeout waiting for ${method}`));
        }, 15000);
        pending.set(currentId, (message) => {
          clearTimeout(timer);
          resolve(message);
        });
        child.stdin.write(JSON.stringify({ jsonrpc: '2.0', id: currentId, method, params }) + '\n');
      });
    },
    notify(method, params = {}) {
      child.stdin.write(JSON.stringify({ jsonrpc: '2.0', method, params }) + '\n');
    },
    close() {
      child.stdin.end();
    },
  };
}

test('stdio protocol handshake, tools/list, and tools/call', async () => {
  const client = startClient();

  const init = await client.request('initialize', {
    protocolVersion: '2024-11-05',
    capabilities: {},
    clientInfo: { name: 'test-client', version: '1.0.0' },
  });
  assert.equal(init.result.serverInfo.name, 'nigeria-locations-mcp');
  assert.ok(init.result.capabilities.tools);

  client.notify('notifications/initialized');

  assert.deepEqual((await client.request('ping')).result, {});

  const list = await client.request('tools/list');
  assert.equal(list.result.tools.length, 13);
  assert.deepEqual(list.result.tools.map((t) => t.name).sort(), TOOLS.map((t) => t.name).sort());
  for (const tool of list.result.tools) {
    assert.equal(tool.inputSchema.type, 'object');
    assert.ok(tool.description.length > 20);
  }

  const states = await client.request('tools/call', { name: 'get_states', arguments: { geo_zone: 'SW' } });
  const sw = JSON.parse(states.result.content[0].text);
  assert.equal(sw.length, 6);
  assert.ok(sw.some((s) => s.name === 'Lagos'));

  const postal = await client.request('tools/call', { name: 'lookup_postal_code', arguments: { code: '100283' } });
  assert.equal(JSON.parse(postal.result.content[0].text).lga.name, 'Agege');

  const err = await client.request('tools/call', { name: 'get_state', arguments: { identifier: 'Atlantis' } });
  assert.equal(err.result.isError, true);
  assert.match(err.result.content[0].text, /not found/i);

  const missing = await client.request('unknown/method');
  assert.equal(missing.error.code, -32601);

  client.close();
});

test('all 13 tools return useful offline data', async () => {
  const checks = {
    get_states: (d) => assert.equal(d.length, 37),
    get_state: (d) => assert.equal(d.iso_code, 'NG-LA'),
    get_lgas: (d) => assert.equal(d.length, 20),
    search_lgas: (d) => assert.equal(d[0].name, 'Agege'),
    search_locations: (d) => assert.equal(d[0].name, 'Akwa Ibom'),
    lookup_postal_code: (d) => assert.equal(d.lga.name, 'Agege'),
    nearby_locations: (d) => assert.ok(d.length > 0 && d[0].distance_km >= 0),
    get_geo_zones: (d) => assert.equal(d.length, 6),
    get_countries: (d) => assert.ok(d.length >= 250),
    get_country: (d) => assert.equal(d.iso3, 'NGA'),
    get_country_states: (d) => assert.ok(d.length > 0),
    distance_between: (d) => assert.ok(d.distance_km > 0),
    validate_nigeria_coordinates: (d) => {
      assert.equal(d.in_nigeria, true);
      assert.ok(d.nearest_lga);
    },
  };

  const args = {
    get_state: { identifier: 'NG-LA' },
    get_lgas: { state: 'lagos' },
    search_lgas: { query: 'Agege', state: 'Lagos' },
    search_locations: { query: 'Akwa-Ibom', type: 'state' },
    lookup_postal_code: { code: '100283' },
    nearby_locations: { lat: 6.5244, lng: 3.3792, radius_km: 30 },
    get_country: { identifier: 'NG' },
    get_country_states: { country: 'NG' },
    distance_between: { from: 'Ikeja', to: 'Lagos Island' },
    validate_nigeria_coordinates: { lat: 6.5244, lng: 3.3792 },
  };

  assert.deepEqual(Object.keys(checks).sort(), TOOLS.map((t) => t.name).sort());

  for (const [name, assertData] of Object.entries(checks)) {
    const data = await callTool(name, args[name] ?? {});
    assertData(data);
  }
});

test('invalid JSON-RPC request returns -32600', async () => {
  const response = await handleMessage({ jsonrpc: '1.0', id: 7, method: 'ping' });
  assert.equal(response.error.code, -32600);
});
