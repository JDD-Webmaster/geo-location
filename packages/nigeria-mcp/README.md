# @uselodger/nigeria-mcp

Offline [Model Context Protocol (MCP)](https://modelcontextprotocol.io/) stdio server for Nigerian and global location data. Gives Claude, ChatGPT, Cursor, Windsurf, Cline, and any MCP-compatible agent direct access to 37 Nigerian states + FCT, 764 LGAs, NIPOST postal codes, centroid coordinates, geopolitical zones, 250 global countries, and 5,084 global states/provinces — **no API key, no network, zero external dependencies**.

Powered by [`@uselodger/nigeria-locations`](https://www.npmjs.com/package/@uselodger/nigeria-locations) and the same dataset behind [nigeria.jamiuadewaleyusuf.com](https://nigeria.jamiuadewaleyusuf.com/).

## Install / run

```bash
npx -y @uselodger/nigeria-mcp
```

Or install globally:

```bash
npm install -g @uselodger/nigeria-mcp
nigeria-mcp
```

### Claude Desktop / Claude Code

```json
{
  "mcpServers": {
    "nigeria-locations": {
      "command": "npx",
      "args": ["-y", "@uselodger/nigeria-mcp"]
    }
  }
}
```

### Cursor / Windsurf / Cline / other MCP clients

Use the same `command` + `args` in their MCP settings (`mcp.json` / `.cursor/mcp.json`). Transport is **stdio**; JSON-RPC 2.0 messages are newline-delimited on stdin/stdout.

## Tools (13)

| Tool | Purpose |
| --- | --- |
| `get_states` | All 37 states + FCT, optional `geo_zone` filter (`SW`, `South West`) |
| `get_state` | One state by slug, name, alias (`Abuja`, `Akwa-Ibom`), or ISO code (`NG-LA`) |
| `get_lgas` | All 764 LGAs, or scoped with `state` |
| `search_lgas` | Substring LGA search, optional `state` and `limit` |
| `search_locations` | Ranked fuzzy search across states, LGAs, countries, global states; alias-aware |
| `lookup_postal_code` | Resolve a 6-digit NIPOST code to LGA + state |
| `nearby_locations` | Haversine radius search around `lat`/`lng` (LGA or state) |
| `get_geo_zones` | 6 geopolitical zones with grouped states |
| `get_countries` | 250 global countries, filter by `q`, `region`, `subregion` |
| `get_country` | One country by ISO2/ISO3/numeric/name |
| `get_country_states` | 5,084 global states/provinces for a country |
| `distance_between` | Haversine km + rough duration between coordinates or named places |
| `validate_nigeria_coordinates` | Check coordinates are in Nigeria + nearest LGA |

Every tool returns JSON text in the standard MCP `content: [{ type: "text", text }]` shape. Errors return `isError: true` with an explanatory message rather than crashing the server.

## Protocol support

- `initialize` → `protocolVersion: 2024-11-05`, `capabilities.tools`, `serverInfo`
- `notifications/initialized` (no response)
- `ping` → `{}`
- `tools/list` → all 13 tool definitions with JSON Schemas
- `tools/call` → executes a tool by name with `arguments`
- JSON-RPC errors: `-32600` invalid request, `-32601` method not found, `-32602` invalid params, `-32700` parse error

## Development

```bash
node --test test/*.test.js
```

The test suite spawns the real stdio server and exercises the complete protocol handshake plus all 13 tools.

## Honest limits

- Coordinates are centroids of major towns/headquarters, not polygon boundaries.
- Dataset has 764 LGAs; verify against an authoritative list for compliance/KYC use.
- No wards, polling units, streets, POIs, live traffic, or street-level geocoding. For hosted geocoding/routing use the [REST API](https://nigeria.jamiuadewaleyusuf.com/openapi.json).

## License

Code MIT. Bundled geographic data primarily ODbL v1.0 with attribution — see [data attribution](https://jdd-webmaster.github.io/geo-location/data/).
