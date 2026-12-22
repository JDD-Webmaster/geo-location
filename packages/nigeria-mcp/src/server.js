import { TOOLS, callTool } from './tools.js';

export const SERVER_INFO = {
  name: 'nigeria-locations-mcp',
  version: '1.0.0',
};

export const PROTOCOL_VERSION = '2024-11-05';

/**
 * Handle one JSON-RPC message. Returns a JSON-RPC response object,
 * or null for notifications (which must not receive a response).
 */
export async function handleMessage(message) {
  if (!message || typeof message !== 'object' || message.jsonrpc !== '2.0') {
    return {
      jsonrpc: '2.0',
      id: message?.id ?? null,
      error: { code: -32600, message: 'Invalid Request' },
    };
  }

  const { id, method, params } = message;
  const isNotification = id === undefined;
  const reply = (result) => (isNotification ? null : { jsonrpc: '2.0', id, result });
  const fail = (code, msg) => (isNotification ? null : { jsonrpc: '2.0', id, error: { code, message: msg } });

  switch (method) {
    case 'initialize':
      return reply({
        protocolVersion: PROTOCOL_VERSION,
        capabilities: { tools: { listChanged: false } },
        serverInfo: SERVER_INFO,
        instructions: 'Offline Nigerian and global location data. No API key or network access required. Prefer get_state/get_lgas/lookup_postal_code for structured data and search_locations for fuzzy queries.',
      });

    case 'notifications/initialized':
    case 'initialized':
      return null;

    case 'ping':
      return reply({});

    case 'tools/list':
      return reply({ tools: TOOLS });

    case 'tools/call': {
      const { name, arguments: args } = params ?? {};
      if (typeof name !== 'string') return fail(-32602, 'Missing tool name');
      if (args !== undefined && (typeof args !== 'object' || args === null || Array.isArray(args))) {
        return fail(-32602, 'arguments must be an object');
      }

      try {
        const data = await callTool(name, args ?? {});
        const text = typeof data === 'string' ? data : JSON.stringify(data, null, 2);
        return reply({ content: [{ type: 'text', text }] });
      } catch (error) {
        return reply({
          content: [{ type: 'text', text: error?.message ?? String(error) }],
          isError: true,
        });
      }
    }

    default:
      return fail(-32601, `Method not found: ${method}`);
  }
}

/** Run a line-delimited JSON-RPC stdio MCP server. */
export async function startStdioServer(input = process.stdin, output = process.stdout) {
  let buffer = '';

  for await (const chunk of input) {
    buffer += typeof chunk === 'string' ? chunk : chunk.toString('utf8');

    let newlineIndex;
    while ((newlineIndex = buffer.indexOf('\n')) !== -1) {
      const line = buffer.slice(0, newlineIndex).trim();
      buffer = buffer.slice(newlineIndex + 1);
      if (!line) continue;

      let message;
      try {
        message = JSON.parse(line);
      } catch {
        const response = { jsonrpc: '2.0', id: null, error: { code: -32700, message: 'Parse error' } };
        output.write(JSON.stringify(response) + '\n');
        continue;
      }

      const response = await handleMessage(message);
      if (response !== null) {
        output.write(JSON.stringify(response) + '\n');
      }
    }
  }

  if (buffer.trim()) {
    try {
      const response = await handleMessage(JSON.parse(buffer.trim()));
      if (response !== null) output.write(JSON.stringify(response) + '\n');
    } catch {
      output.write(JSON.stringify({ jsonrpc: '2.0', id: null, error: { code: -32700, message: 'Parse error' } }) + '\n');
    }
  }
}
