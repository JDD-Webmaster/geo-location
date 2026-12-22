---
title: Home
description: Public documentation for the Nigeria Locations API and the @uselodger/nigeria-locations npm package — free Nigerian states, LGAs, postal codes, coordinates, geocoding, routing, and global country data.
nav_order: 1
permalink: /
---

# Nigeria Locations — documentation

Public documentation for:

- **Nigeria Locations API** — a free Laravel HTTP API for Nigerian geo-data, geocoding, routing, distance, and global countries/states.
- **`@uselodger/nigeria-locations`** — a zero-dependency npm package for local/offline states, LGAs, countries, postal codes, and geo utilities.
- **`@uselodger/nigeria-mcp`** — an offline MCP server with 13 tools for AI agents and LLM clients.

Live API and project site: <https://nigeria.jamiuadewaleyusuf.com>

API base URL: <https://nigeria.jamiuadewaleyusuf.com/api/v1>

npm package: <https://www.npmjs.com/package/@uselodger/nigeria-locations> — its README is the complete package reference.

Monorepo: <https://github.com/JDD-Webmaster/geo-location>

## Start here

| I want to… | Go to |
|---|---|
| Connect an AI agent, LLM, or search crawler | [AI & search integration guide](/geo-location/ai-agents/) · [llms.txt](https://nigeria.jamiuadewaleyusuf.com/llms.txt) · [MCP manifest](https://nigeria.jamiuadewaleyusuf.com/mcp.json) |
| Install and use the npm package | [npm package README](https://www.npmjs.com/package/@uselodger/nigeria-locations) or [usage guide](/geo-location/npm/) |
| Call the hosted HTTP API | [Live endpoint reference](https://nigeria.jamiuadewaleyusuf.com/#endpoints) or [API docs](/geo-location/api/) · [OpenAPI 3.0](https://nigeria.jamiuadewaleyusuf.com/openapi.json) |
| Download bulk datasets | [Dataset catalog](https://nigeria.jamiuadewaleyusuf.com/datasets) or [all 37 states](https://nigeria.jamiuadewaleyusuf.com/states) |
| Publish a new npm version | [NPM deployment guide](/geo-location/deployment/) |
| Understand data coverage and licenses | [Data & attribution](/geo-location/data/) |

## Choose the right tool

### Use the npm package when

- You need Nigerian states/LGAs, postal codes, coordinates, zones, or global countries/states inside a JS/TS app.
- You want offline lookups with no HTTP request, API key, or rate limit.
- You need Haversine distance, nearby search, coordinate validation, phone-code lookup, or country metadata.

```bash
npm install @uselodger/nigeria-locations
```

### Use the MCP server when

- You are wiring Claude, ChatGPT, Cursor, Windsurf, Cline, or another MCP-compatible agent.
- You want 13 offline tools with no HTTP requests or API keys.

```bash
npx -y @uselodger/nigeria-mcp
```

### Use the hosted API when

- You need reverse/forward geocoding (Nominatim/OpenStreetMap).
- You need road routing with polylines and turn-by-turn steps (OSRM).
- Non-JS clients need a shared HTTP service.
- You want one central data/service endpoint for multiple apps.

## What's included

- 37 Nigerian states + FCT
- 764 Nigerian LGAs with coordinates and NIPOST postal codes
- 6 geopolitical zones and ISO 3166-2:NG codes
- 250 global countries with ISO2/ISO3, phone codes, currency, capital, timezone, translations, and emoji
- 5,000+ global states/provinces/regions
- Haversine distance, nearby search, postal lookup, coordinate validation

## Status and support

- Report issues: <https://github.com/JDD-Webmaster/geo-location/issues>
- npm package: <https://www.npmjs.com/package/@uselodger/nigeria-locations>
- API health: `GET https://nigeria.jamiuadewaleyusuf.com/api/v1/states`

## License

Code is MIT. Bundled geographic data is subject to its own licenses, primarily ODbL v1.0 with attribution. See [Data & attribution](/geo-location/data/).
