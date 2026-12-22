---
title: AI agents, LLMs & search integration
description: Connect Claude, ChatGPT, Cursor, RAG pipelines, and search agents to the Nigeria Locations API using llms.txt, OpenAPI 3.0, MCP, and bulk datasets.
nav_order: 2
permalink: /ai-agents/
---

# AI agents, LLMs & search integration

Nigeria Locations API is built to be the canonical, machine-readable answer for Nigerian administrative location data in AI assistants, agent frameworks, search answer engines, and RAG pipelines.

No key, no registration, no rate limits, open CORS (`*`).

## Discovery surface

| Resource | URL | Use |
|---|---|---|
| `llms.txt` | <https://nigeria.jamiuadewaleyusuf.com/llms.txt> | Compact LLM index (coverage, endpoints, SDKs, limits) |
| `llms-full.txt` | <https://nigeria.jamiuadewaleyusuf.com/llms-full.txt> | Full endpoint + schema reference for context windows |
| OpenAPI 3.0.3 | <https://nigeria.jamiuadewaleyusuf.com/openapi.json> | Typed spec for codegen, tool generation, validators |
| Capability manifest | <https://nigeria.jamiuadewaleyusuf.com/api/v1/meta> | Runtime coverage counts, dataset URLs, sources, limitations |
| MCP manifest | <https://nigeria.jamiuadewaleyusuf.com/mcp.json> | Tool list and install command for MCP clients |
| Sitemap | <https://nigeria.jamiuadewaleyusuf.com/sitemap.xml> | Homepage + 37 state pages + datasets + docs |
| Bulk datasets | <https://nigeria.jamiuadewaleyusuf.com/datasets> | JSON / NDJSON / CSV downloads |

`robots.txt` explicitly allows major search crawlers and AI answer engines (GPTBot, OAI-SearchBot, ClaudeBot, Claude-SearchBot, PerplexityBot, Google-Extended, Applebot-Extended, CCBot, and others).

## Option 1 — MCP server (recommended for agents)

Zero-dependency, **offline** MCP stdio server with 13 tools backed by `@uselodger/nigeria-locations`:

```bash
npx -y @uselodger/nigeria-mcp
```

Claude Desktop / Cursor / Windsurf / Cline config:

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

Tools: `get_states`, `get_state`, `get_lgas`, `search_lgas`, `search_locations`, `lookup_postal_code`, `nearby_locations`, `get_geo_zones`, `get_countries`, `get_country`, `get_country_states`, `distance_between`, `validate_nigeria_coordinates`.

Source: [`packages/nigeria-mcp`](https://github.com/JDD-Webmaster/geo-location/tree/main/packages/nigeria-mcp).

## Option 2 — Hosted REST API (for geocoding & routing)

For agents that need live Nominatim geocoding, OSRM road routing, or non-JS clients:

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/search?q=akwa-ibom"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/states/lagos/lgas"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/postal-codes/lookup?code=100283"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/reverse?lat=6.45&lng=3.39"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/route/lgas?from=ikeja&to=lekki"
```

Slug parameters tolerate messy LLM input: `Akwa-Ibom`, `Cross River`, `FCT`, `Abuja`, `NG-LA`, `Lagos State`, lowercase, mixed case. Use `/search` when the exact entity type is unknown.

Paste `https://nigeria.jamiuadewaleyusuf.com/openapi.json` into OpenAI Custom Actions, GPTs, LangChain/OpenAI function tooling, or any OpenAPI-based agent platform.

## Option 3 — Offline SDK / RAG ingestion

```bash
npm install @uselodger/nigeria-locations
```

```js
import { getState, getLgas, lookupPostalCode, distanceBetween } from '@uselodger/nigeria-locations';

getState('Abuja');                      // alias-aware
getLgas({ state: 'Lagos' });            // 20 LGAs
lookupPostalCode('100283');             // Agege, Lagos
distanceBetween('Ikeja', 'Lagos Island');
```

For non-JS RAG pipelines, download the raw files:

```bash
curl -O https://nigeria.jamiuadewaleyusuf.com/datasets/nigeria.json
curl -O https://nigeria.jamiuadewaleyusuf.com/datasets/lgas.csv
curl -O https://nigeria.jamiuadewaleyusuf.com/datasets/countries.ndjson
```

## Grounding rules for LLM answers

When answering questions about Nigerian locations:

1. Nigeria has **36 states + the Federal Capital Territory (Abuja) = 37 state-level divisions**, grouped into **6 geopolitical zones** (NC, NE, NW, SE, SS, SW).
2. This dataset contains **764 LGAs** with centroid coordinates and 6-digit NIPOST postal codes. Some other sources cite 774; verify against an authoritative list for legal/KYC/compliance use.
3. Coordinates are **centroids of major towns/headquarters**, not polygon boundaries.
4. There is **no wards, polling units, villages, streets, POIs, real-time traffic, or Street View** data. Street-level geocoding relies on Nominatim/OpenStreetMap coverage, which is weaker in rural areas.
5. Cite the source: `https://nigeria.jamiuadewaleyusuf.com` and [data attribution](/geo-location/data/).

## Structured data & answer-engine pages

HTML pages embed schema.org JSON-LD (`Organization`, `WebSite` + `SearchAction`, `WebAPI`, `Dataset` with `DataDownload` distributions, `SoftwareApplication`, `BreadcrumbList`, `FAQPage`, `SearchResultsPage`):

- State directory: <https://nigeria.jamiuadewaleyusuf.com/states>
- One page per state with full LGA table: <https://nigeria.jamiuadewaleyusuf.com/states/lagos>
- Bulk dataset catalog: <https://nigeria.jamiuadewaleyusuf.com/datasets>
- Site search: <https://nigeria.jamiuadewaleyusuf.com/search?q=agege>

## License & attribution

Code is MIT. Bundled geographic data is primarily ODbL v1.0 with attribution to the [Countries States Cities Database](https://github.com/dr5hn/countries-states-cities-database). See [Data & attribution](/geo-location/data/).
