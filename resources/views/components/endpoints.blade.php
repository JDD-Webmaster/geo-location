<section id="endpoints" class="alt-bg">
    <div class="section-inner">
        <p class="section-eyebrow">API Reference</p>
        <h2 class="section-heading font-display">24 endpoints. Zero setup.</h2>
        <p class="section-sub">No API key. No registration. No rate limit headers. All responses return a consistent JSON envelope.</p>

        <div class="base-url-banner">
            <span class="base-url-label">BASE URL</span>
            <span class="base-url-value font-mono">https://nigeria.jamiuadewaleyusuf.com/api/v1</span>
            <button class="copy-inline-btn" onclick="copyText('https://nigeria.jamiuadewaleyusuf.com/api/v1', this)">Copy</button>
        </div>

        {{-- RESPONSE ENVELOPE --}}
        <div style="margin-bottom:2rem;">
            <p style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.75rem;font-family:'JetBrains Mono',monospace;text-transform:uppercase;letter-spacing:0.08em;">Response Envelope</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div class="code-block" style="position:static;">
<pre style="font-size:0.74rem;line-height:1.75;color:#ccc;">{
  <span style="color:#7dd3fc">"status"</span>: <span style="color:#a3e635">"success"</span>,  <span style="color:#555">// or "error"</span>
  <span style="color:#7dd3fc">"data"</span>:   { ... },
  <span style="color:#7dd3fc">"meta"</span>:   { <span style="color:#7dd3fc">"total"</span>: 20 }
}
<span style="color:#555">// Errors:</span>
{
  <span style="color:#7dd3fc">"status"</span>:  <span style="color:#a3e635">"error"</span>,
  <span style="color:#7dd3fc">"message"</span>: <span style="color:#a3e635">"State not found"</span>
}</pre>
                </div>
                <div style="display:flex;flex-direction:column;gap:0.75rem;">
                    <div class="anatomy-note" style="margin-top:0;">
                        <p class="anatomy-note-title">Slug resolution</p>
                        <p class="anatomy-note-text">All <code style="font-family:'JetBrains Mono',monospace;font-size:0.8rem;">{slug}</code> params accept slug (<code style="font-family:'JetBrains Mono',monospace;">lagos</code>), name (<code style="font-family:'JetBrains Mono',monospace;">Lagos</code>), or ISO code (<code style="font-family:'JetBrains Mono',monospace;">NG-LA</code>). Case-insensitive.</p>
                    </div>
                    <div class="anatomy-note">
                        <p class="anatomy-note-title">HTTP codes</p>
                        <p class="anatomy-note-text"><code style="font-family:'JetBrains Mono',monospace;">200</code> Success &nbsp;·&nbsp; <code style="font-family:'JetBrains Mono',monospace;">404</code> Not found &nbsp;·&nbsp; <code style="font-family:'JetBrains Mono',monospace;">422</code> Validation error</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="endpoint-grid">

            {{-- 21 Global countries --}}
            <div class="endpoint-card" id="ep21">
                <button class="endpoint-header" onclick="toggleEndpoint('ep21')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/countries</span>
                    <span class="endpoint-desc">All 250 countries with ISO, currency, phone, timezone</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">region</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">e.g. <code style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;">Africa</code></td></tr>
                        <tr><td class="param-name">subregion</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">e.g. <code style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;">Western Africa</code></td></tr>
                        <tr><td class="param-name">q</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Name, ISO, capital, currency, phone code (min 2 chars)</td></tr>
                        <tr><td class="param-name">limit</td><td class="param-type">int</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">1–250, default <code style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;">250</code></td></tr>
                    </table>
                    <p class="example-label">Example</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/countries?region=Africa

{
  "status": "success",
  "data": [{ "id": 161, "name": "Nigeria", "iso2": "NG", "iso3": "NGA",
             "phone_code": "234", "currency": "NGN", "emoji": "🇳🇬" }],
  "meta": { "total": 54 }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 22 Country detail --}}
            <div class="endpoint-card" id="ep22">
                <button class="endpoint-header" onclick="toggleEndpoint('ep22')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/countries/{code}</span>
                    <span class="endpoint-desc">Country by ISO2, ISO3, numeric code, or name</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Case-insensitive. Works with <code style="font-family:'JetBrains Mono',monospace;">NG</code>, <code style="font-family:'JetBrains Mono',monospace;">NGA</code>, <code style="font-family:'JetBrains Mono',monospace;">566</code>, or <code style="font-family:'JetBrains Mono',monospace;">Nigeria</code>.</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/countries/NG</pre>
                    </div>
                </div>
            </div>

            {{-- 23 Country states --}}
            <div class="endpoint-card" id="ep23">
                <button class="endpoint-header" onclick="toggleEndpoint('ep23')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/countries/{code}/states</span>
                    <span class="endpoint-desc">Global states/provinces for a country</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Distinct from <code style="font-family:'JetBrains Mono',monospace;">/states</code>, which is the richer Nigeria-specific dataset with LGAs and geo zones.</p>
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">state_code</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Exact code, e.g. <code style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;">CA</code></td></tr>
                        <tr><td class="param-name">q</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Name or code (min 2 chars)</td></tr>
                        <tr><td class="param-name">limit</td><td class="param-type">int</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">1–5000, default <code style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;">5000</code></td></tr>
                    </table>
                    <p class="example-label">Example</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/countries/NG/states?state_code=AB

{
  "status": "success",
  "data": [{ "id": 303, "name": "Abia", "state_code": "AB",
             "country": "Nigeria", "country_code": "NG",
             "coordinates": { "lat": 5.45, "lng": 7.55 } }],
  "meta": { "country": "Nigeria", "country_code": "NG", "total": 1 }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 24 Country state detail --}}
            <div class="endpoint-card" id="ep24">
                <button class="endpoint-header" onclick="toggleEndpoint('ep24')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/countries/{code}/states/{state}</span>
                    <span class="endpoint-desc">One state/province by code or name</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/countries/NG/states/AB
GET /api/v1/countries/NG/states/abia</pre>
                    </div>
                </div>
            </div>

            {{-- 1 States --}}
            <div class="endpoint-card" id="ep1">
                <button class="endpoint-header" onclick="toggleEndpoint('ep1')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/states</span>
                    <span class="endpoint-desc">All 37 states with full geo data</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">geo_zone</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Filter: <code style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;">NC NE NW SE SS SW</code></td></tr>
                    </table>
                    <p class="example-label">Example</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/states?geo_zone=SW

{
  "status": "success",
  "data": [{
    "id": 25, "name": "Lagos", "slug": "lagos",
    "capital": "Ikeja", "geo_zone": "SW",
    "geo_zone_full": "South West", "iso_code": "NG-LA",
    "country_code": "NG",
    "coordinates": { "lat": 6.5244, "lng": 3.3792 },
    "postal_prefix": "100", "lga_count": 20
  }],
  "meta": { "total": 6 }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 2 State detail --}}
            <div class="endpoint-card" id="ep2">
                <button class="endpoint-header" onclick="toggleEndpoint('ep2')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/states/{slug}</span>
                    <span class="endpoint-desc">Single state by slug, name, or ISO code</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Accepts slug, state name, or ISO 3166-2:NG code. Case-insensitive.</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/states/lagos
GET /api/v1/states/Lagos    # also works
GET /api/v1/states/NG-LA    # also works</pre>
                    </div>
                </div>
            </div>

            {{-- 3 LGAs by state --}}
            <div class="endpoint-card" id="ep3">
                <button class="endpoint-header" onclick="toggleEndpoint('ep3')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/states/{slug}/lgas</span>
                    <span class="endpoint-desc">All LGAs for a state</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/states/rivers/lgas

{
  "status": "success",
  "data": [{
    "name": "Port Harcourt", "slug": "port-harcourt",
    "state": "Rivers",
    "coordinates": { "lat": 4.8156, "lng": 7.0498 },
    "postal_code": "500001"
  }],
  "meta": {
    "state": { "name": "Rivers", "capital": "Port Harcourt" },
    "total": 23
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 4 State bounds --}}
            <div class="endpoint-card" id="ep4">
                <button class="endpoint-header" onclick="toggleEndpoint('ep4')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/states/{slug}/bounds</span>
                    <span class="endpoint-desc">Bounding box + center for map camera</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Returns geographic bounding box and center point. Use to fly a map camera to show a full state.</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/states/lagos/bounds

{
  "data": {
    "state": "Lagos",
    "south": 6.3934, "north": 6.7022,
    "west": 3.0982,  "east": 3.7297,
    "center": { "lat": 6.5244, "lng": 3.3792 }
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 5 All LGAs --}}
            <div class="endpoint-card" id="ep5">
                <button class="endpoint-header" onclick="toggleEndpoint('ep5')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/lgas</span>
                    <span class="endpoint-desc">All 764 LGAs in the current dataset</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">state</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Filter by state slug or name</td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/lgas?state=kano</code>
                    </div>
                </div>
            </div>

            {{-- 6 LGA search --}}
            <div class="endpoint-card" id="ep6">
                <button class="endpoint-header" onclick="toggleEndpoint('ep6')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/lgas/search</span>
                    <span class="endpoint-desc">Fuzzy LGA name search</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">q</td><td class="param-type">string</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Search term, min 2 chars</td></tr>
                        <tr><td class="param-name">state</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Scope to a single state</td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/lgas/search?q=aba&amp;state=abia</code>
                    </div>
                </div>
            </div>

            {{-- 7 LGA bounds --}}
            <div class="endpoint-card" id="ep7">
                <button class="endpoint-header" onclick="toggleEndpoint('ep7')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/lgas/{slug}/bounds</span>
                    <span class="endpoint-desc">Bounding box for an LGA</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/lgas/ikeja/bounds

{
  "data": {
    "lga": "Ikeja", "state": "Lagos",
    "south": 6.5518, "north": 6.6518,
    "west": 3.3015,  "east": 3.4015,
    "center": { "lat": 6.6018, "lng": 3.3515 }
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 8 Nearby LGAs --}}
            <div class="endpoint-card" id="ep8">
                <button class="endpoint-header" onclick="toggleEndpoint('ep8')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/lgas/{slug}/nearby-lgas</span>
                    <span class="endpoint-desc">LGAs surrounding a given LGA</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Default</th><th>Description</th></tr>
                        <tr><td class="param-name">radius</td><td class="param-type">float</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;">50</td><td style="font-size:0.82rem;color:var(--text-muted);">Radius in km (max 500)</td></tr>
                        <tr><td class="param-name">limit</td><td class="param-type">int</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;">10</td><td style="font-size:0.82rem;color:var(--text-muted);">Max results (max 50)</td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/lgas/ikeja/nearby-lgas?radius=30&amp;limit=5</code>
                    </div>
                </div>
            </div>

            {{-- 9 Geo zones --}}
            <div class="endpoint-card" id="ep9">
                <button class="endpoint-header" onclick="toggleEndpoint('ep9')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/geo-zones</span>
                    <span class="endpoint-desc">All 6 geopolitical zones with states grouped</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/geo-zones

{
  "data": [{
    "zone": "NC", "zone_full": "North Central",
    "state_count": 7, "states": [ ... ]
  }],
  "meta": { "total_zones": 6 }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 10 Zone states --}}
            <div class="endpoint-card" id="ep10">
                <button class="endpoint-header" onclick="toggleEndpoint('ep10')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/geo-zones/{zone}/states</span>
                    <span class="endpoint-desc">States in a geopolitical zone</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Accepts short form (<code style="font-family:'JetBrains Mono',monospace;">SW</code>) or full name (<code style="font-family:'JetBrains Mono',monospace;">South West</code>).</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/geo-zones/SW/states</code>
                    </div>
                </div>
            </div>

            {{-- 11 Postal lookup --}}
            <div class="endpoint-card" id="ep11">
                <button class="endpoint-header" onclick="toggleEndpoint('ep11')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/postal-codes/lookup</span>
                    <span class="endpoint-desc">Reverse postal code → state + LGA</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">code</td><td class="param-type">string</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">NIPOST code (3–10 digits). Tries exact LGA match, falls back to state prefix.</td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/postal-codes/lookup?code=100283</code>
                    </div>
                </div>
            </div>

            {{-- 12 Nearby --}}
            <div class="endpoint-card" id="ep12">
                <button class="endpoint-header" onclick="toggleEndpoint('ep12')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/nearby</span>
                    <span class="endpoint-desc">LGAs or states within a radius (Haversine)</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Default</th><th>Description</th></tr>
                        <tr><td class="param-name">lat</td><td class="param-type">float</td><td><span class="param-required">required</span></td><td>—</td><td style="font-size:0.82rem;color:var(--text-muted);">Latitude</td></tr>
                        <tr><td class="param-name">lng</td><td class="param-type">float</td><td><span class="param-required">required</span></td><td>—</td><td style="font-size:0.82rem;color:var(--text-muted);">Longitude</td></tr>
                        <tr><td class="param-name">radius</td><td class="param-type">float</td><td><span class="param-optional">optional</span></td><td>100</td><td style="font-size:0.82rem;color:var(--text-muted);">km, max 500</td></tr>
                        <tr><td class="param-name">limit</td><td class="param-type">int</td><td><span class="param-optional">optional</span></td><td>10</td><td style="font-size:0.82rem;color:var(--text-muted);">max 50</td></tr>
                        <tr><td class="param-name">type</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td>lga</td><td style="font-size:0.82rem;color:var(--text-muted);"><code style="font-family:'JetBrains Mono',monospace;">lga</code> or <code style="font-family:'JetBrains Mono',monospace;">state</code></td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/nearby?lat=6.45&amp;lng=3.39&amp;radius=30&amp;limit=5</code>
                    </div>
                </div>
            </div>

            {{-- 13 Reverse geocode --}}
            <div class="endpoint-card" id="ep13">
                <button class="endpoint-header" onclick="toggleEndpoint('ep13')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/geocode/reverse</span>
                    <span class="endpoint-desc">lat/lng → full address + LGA + state</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Calls Nominatim (OpenStreetMap) + enriches with local LGA/state from DB. Cached 24h. Falls back to local DB if Nominatim is down.</p>
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th></tr>
                        <tr><td class="param-name">lat</td><td class="param-type">float</td><td><span class="param-required">required</span></td></tr>
                        <tr><td class="param-name">lng</td><td class="param-type">float</td><td><span class="param-required">required</span></td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/geocode/reverse?lat=6.45&amp;lng=3.39

{
  "data": {
    "full_address": "Allen Avenue, Ikeja, Lagos, Nigeria",
    "coordinates": { "lat": 6.45, "lng": 3.39 },
    "address_parts": {
      "road": "Allen Avenue", "suburb": "Ikeja",
      "city": "Lagos", "postcode": "100281"
    },
    "lga":   { "name": "Ikeja", "postal_code": "100281" },
    "state": { "name": "Lagos", "geo_zone": "SW" },
    "source": "nominatim+local"
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 14 Forward geocode --}}
            <div class="endpoint-card" id="ep14">
                <button class="endpoint-header" onclick="toggleEndpoint('ep14')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/geocode/search</span>
                    <span class="endpoint-desc">Address autocomplete → coordinates (replaces Google Places)</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Queries Nominatim constrained to Nigeria. Returns short names for dropdown display. Cached 1h.</p>
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">q</td><td class="param-type">string</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Min 3 chars</td></tr>
                        <tr><td class="param-name">limit</td><td class="param-type">int</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Max 10, default 8</td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/geocode/search?q=Victoria+Island+Lagos&amp;limit=5</code>
                    </div>
                </div>
            </div>

            {{-- 15 Batch reverse --}}
            <div class="endpoint-card" id="ep15">
                <button class="endpoint-header" onclick="toggleEndpoint('ep15')">
                    <span class="method-badge">POST</span>
                    <span class="endpoint-path">/geocode/batch</span>
                    <span class="endpoint-desc">Batch reverse geocode — up to 20 coords, local DB only</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">No external API calls — purely local Haversine match. No rate limit. Use for bulk GPS log processing or analytics pipelines.</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>POST /api/v1/geocode/batch
Content-Type: application/json

{
  "points": [
    { "lat": 6.45, "lng": 3.39 },
    { "lat": 9.07, "lng": 7.39 }
  ]
}

// Each returns: lga, state, distance_to_lga_center_km</pre>
                    </div>
                </div>
            </div>

            {{-- 16 Validate coords --}}
            <div class="endpoint-card" id="ep16">
                <button class="endpoint-header" onclick="toggleEndpoint('ep16')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/geocode/validate</span>
                    <span class="endpoint-desc">Check if coordinates are inside Nigeria</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/geocode/validate?lat=6.45&amp;lng=3.39

{
  "data": {
    "lat": 6.45, "lng": 3.39,
    "valid": true, "in_nigeria": true,
    "nearest_lga": {
      "name": "Ikeja", "state": "Lagos", "distance_km": 2.3
    }
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 17 Route coords --}}
            <div class="endpoint-card" id="ep17">
                <button class="endpoint-header" onclick="toggleEndpoint('ep17')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/route</span>
                    <span class="endpoint-desc">Road route between coordinates — polyline, distance, duration, turn-by-turn</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Powered by OSRM (free, no key). Returns Leaflet-ready polyline. Falls back to Haversine if OSRM unavailable. Cached 30min.</p>
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">from_lat / from_lng</td><td class="param-type">float</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Origin coordinates</td></tr>
                        <tr><td class="param-name">to_lat / to_lng</td><td class="param-type">float</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Destination coordinates</td></tr>
                        <tr><td class="param-name">profile</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);"><code style="font-family:'JetBrains Mono',monospace;">driving</code> | <code style="font-family:'JetBrains Mono',monospace;">walking</code> | <code style="font-family:'JetBrains Mono',monospace;">cycling</code></td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/route?from_lat=6.45&amp;from_lng=3.39&amp;to_lat=9.07&amp;to_lng=7.39

{
  "data": {
    "distance_km": 487.3,
    "duration_minutes": 365,
    "duration_text": "6 hr 5 mins",
    "profile": "driving",
    "polyline": [[6.45, 3.39], [6.48, 3.41], ...],
    "steps": [
      { "instruction": "turn right", "name": "Allen Avenue",
        "distance_km": 0.8, "duration_min": 3 }
    ],
    "source": "osrm"
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 18 Route LGAs --}}
            <div class="endpoint-card" id="ep18">
                <button class="endpoint-header" onclick="toggleEndpoint('ep18')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/route/lgas</span>
                    <span class="endpoint-desc">Road route between two LGAs by slug</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <table class="param-table">
                        <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
                        <tr><td class="param-name">from</td><td class="param-type">string</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Origin LGA slug</td></tr>
                        <tr><td class="param-name">to</td><td class="param-type">string</td><td><span class="param-required">required</span></td><td style="font-size:0.82rem;color:var(--text-muted);">Destination LGA slug</td></tr>
                        <tr><td class="param-name">profile</td><td class="param-type">string</td><td><span class="param-optional">optional</span></td><td style="font-size:0.82rem;color:var(--text-muted);">driving | walking | cycling</td></tr>
                    </table>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
                        <code>GET /api/v1/route/lgas?from=ikeja&amp;to=lekki&amp;profile=driving</code>
                    </div>
                </div>
            </div>

            {{-- 19 Straight-line distance --}}
            <div class="endpoint-card" id="ep19">
                <button class="endpoint-header" onclick="toggleEndpoint('ep19')">
                    <span class="method-badge">GET</span>
                    <span class="endpoint-path">/distance</span>
                    <span class="endpoint-desc">Straight-line distance — instant, no external API</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Pure Haversine calculation. Includes rough duration estimate at 40km/h. Zero latency. Use for eligibility checks ("is this within 20km?").</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>GET /api/v1/distance?from_lat=6.45&amp;from_lng=3.39&amp;to_lat=9.07&amp;to_lng=7.39

{
  "data": {
    "distance_km": 418.2, "duration_minutes": 627,
    "duration_text": "10 hr 27 mins",
    "note": "Straight-line estimate. Road distance will be longer.",
    "source": "haversine"
  }
}</pre>
                    </div>
                </div>
            </div>

            {{-- 20 Distance matrix --}}
            <div class="endpoint-card" id="ep20">
                <button class="endpoint-header" onclick="toggleEndpoint('ep20')">
                    <span class="method-badge">POST</span>
                    <span class="endpoint-path">/distance/matrix</span>
                    <span class="endpoint-desc">Many origins × many destinations distance table</span>
                    <span class="endpoint-chevron">▾</span>
                </button>
                <div class="endpoint-body">
                    <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:0.75rem;">Up to 10 origins × 10 destinations = 100 pairs. Results sorted by distance. Use for nearest-warehouse, nearest-agent, or coverage analysis.</p>
                    <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre>POST /api/v1/distance/matrix

{
  "origins": [
    { "lat": 6.45, "lng": 3.39, "label": "Warehouse Lagos" }
  ],
  "destinations": [
    { "lat": 9.07, "lng": 7.39, "label": "Customer Abuja" },
    { "lat": 4.81, "lng": 7.04, "label": "Customer PH" }
  ]
}

// Returns all pairs sorted by distance_km</pre>
                    </div>
                </div>
            </div>

        </div>{{-- /endpoint-grid --}}
    </div>
</section>
