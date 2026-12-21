<section id="scope">
    <div class="section-inner">
        <p class="section-eyebrow">Scope &amp; Limits</p>
        <h2 class="section-heading font-display">What this solves. What it does not.</h2>
        <p class="section-sub">
            Understanding the boundary is as important as understanding the capability.
            This is infrastructure, not a product — know where it ends.
        </p>

        <div class="scope-grid">
            <div class="scope-col">
                <h3>✓ What this API solves</h3>

                <div class="scope-item">
                    <div class="scope-icon">✓</div>
                    <div>
                        <div class="scope-item-title">The hardcoded state/LGA array problem</div>
                        <div class="scope-item-text">One source of truth. Consistent slugs. ISO codes. Authoritative spelling. All 764 LGAs in the current dataset. Fetch once, or self-host with the npm package.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon">✓</div>
                    <div>
                        <div class="scope-item-title">Missing coordinates</div>
                        <div class="scope-item-text">Every state and LGA has GPS centroid coordinates. Every response includes a coordinates object.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon">✓</div>
                    <div>
                        <div class="scope-item-title">Missing NIPOST postal codes</div>
                        <div class="scope-item-text">Every LGA has a 6-digit NIPOST code. Reverse lookup from postal code to LGA + state in one call.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon">✓</div>
                    <div>
                        <div class="scope-item-title">Google Maps bill</div>
                        <div class="scope-item-text">Geocoding, autocomplete, routing, polylines — all replaceable with this API + free tools (OSRM, Nominatim, Leaflet). Zero cost.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon">✓</div>
                    <div>
                        <div class="scope-item-title">Geopolitical zone grouping</div>
                        <div class="scope-item-text">NC/NE/NW/SE/SS/SW zones with states grouped. Not available in any other free structured API.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon">✓</div>
                    <div>
                        <div class="scope-item-title">Proximity search</div>
                        <div class="scope-item-text">Find LGAs or states within any radius. Distance matrix for multi-origin, multi-destination logistics.</div>
                    </div>
                </div>
            </div>

            <div class="scope-col">
                <h3>✗ What this API does NOT solve</h3>

                <div class="scope-item">
                    <div class="scope-icon" style="color:#c00;">✗</div>
                    <div>
                        <div class="scope-item-title">Real-time traffic data</div>
                        <div class="scope-item-text">OSRM routing has no traffic awareness. Lagos go-slow, rush hour, flooding are not accounted for. Use Google Directions with <code style="font-family:'JetBrains Mono',monospace;font-size:0.78rem;">departure_time=now</code> for live traffic — no free alternative exists.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon" style="color:#c00;">✗</div>
                    <div>
                        <div class="scope-item-title">Street-level precision geocoding</div>
                        <div class="scope-item-text">Nominatim coverage of Nigerian streets is incomplete. Rural addresses, new estates, and informal settlement names may return no result. For precision: Google Geocoding API or Mapbox.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon" style="color:#c00;">✗</div>
                    <div>
                        <div class="scope-item-title">Business / POI data</div>
                        <div class="scope-item-text">Administrative boundaries only. No restaurants, hospitals, banks, or petrol stations. Use Google Places or OSM Overpass API (coverage varies).</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon" style="color:#c00;">✗</div>
                    <div>
                        <div class="scope-item-title">Street View / 360° imagery</div>
                        <div class="scope-item-text">No free equivalent for Nigeria. Google Street View only.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon" style="color:#c00;">✗</div>
                    <div>
                        <div class="scope-item-title">Consumer voice navigation</div>
                        <div class="scope-item-text">OSRM routing is for developers drawing polylines, not end-user navigation. No voice guidance, no re-routing on deviation. Use Google Maps app or Waze.</div>
                    </div>
                </div>
                <div class="scope-item">
                    <div class="scope-icon" style="color:#c00;">✗</div>
                    <div>
                        <div class="scope-item-title">Formal uptime guarantee</div>
                        <div class="scope-item-text">Community-hosted on Contabo VPS. No SLA. For production: cache state/LGA responses locally (they almost never change) or self-host.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- DECISION TABLE --}}
        <div style="margin-top:3rem;">
            <h3 style="font-family:'Space Grotesk',sans-serif;font-weight:600;font-size:1rem;margin-bottom:1rem;">Quick decision guide</h3>
            <div style="overflow-x:auto;">
                <table class="decision-table">
                    <thead>
                        <tr>
                            <th>What you need</th>
                            <th>Free solution</th>
                            <th>Paid if you need more</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>State / LGA dropdown</td><td><span class="tag-free">This API</span> /states, /lgas</td><td>—</td></tr>
                        <tr><td>Postal code</td><td><span class="tag-free">This API</span> /postal-codes/lookup</td><td>—</td></tr>
                        <tr><td>Geopolitical zone grouping</td><td><span class="tag-free">This API</span> /geo-zones</td><td>—</td></tr>
                        <tr><td>Coordinates for state / LGA</td><td><span class="tag-free">This API</span> in every response</td><td>—</td></tr>
                        <tr><td>Proximity / nearest LGA</td><td><span class="tag-free">This API</span> /nearby, /nearby-lgas</td><td>—</td></tr>
                        <tr><td>Map rendering</td><td><span class="tag-free">Free</span> Leaflet.js + OpenStreetMap</td><td>Google Maps SDK</td></tr>
                        <tr><td>Address autocomplete</td><td><span class="tag-free">This API</span> /geocode/search</td><td>Google Places API</td></tr>
                        <tr><td>Reverse geocode (lat → address)</td><td><span class="tag-free">This API</span> /geocode/reverse</td><td>Google Geocoding API</td></tr>
                        <tr><td>Road route + polyline</td><td><span class="tag-free">This API</span> /route via OSRM</td><td>Google Directions API</td></tr>
                        <tr><td>Distance + duration estimate</td><td><span class="tag-free">This API</span> /distance</td><td>Google Directions API</td></tr>
                        <tr><td>Real-time traffic</td><td><span class="tag-no">Not available free</span></td><td>Google Directions API</td></tr>
                        <tr><td>Street View</td><td><span class="tag-no">Not available free</span></td><td>Google Street View</td></tr>
                        <tr><td>Business / POI search</td><td><span class="tag-paid">Limited</span> OSM Overpass API</td><td>Google Places API</td></tr>
                        <tr><td>High-res satellite imagery</td><td><span class="tag-paid">Non-commercial</span> Esri</td><td>Google Maps / Mapbox</td></tr>
                        <tr><td>Consumer voice navigation</td><td><span class="tag-no">Use Google Maps / Waze</span></td><td>Google Maps SDK</td></tr>
                        <tr><td>High-volume geocoding (1000s/min)</td><td><span class="tag-paid">Self-host Nominatim</span></td><td>Google / Mapbox</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SELF HOSTING NOTE --}}
        <div style="margin-top:2rem;padding:1.5rem;border:1px solid var(--border);border-radius:8px;background:var(--off-white);">
            <p style="font-family:'Space Grotesk',sans-serif;font-weight:600;font-size:0.9rem;margin-bottom:0.6rem;">Self-hosting for production scale</p>
            <p style="font-size:0.85rem;color:var(--text-muted);line-height:1.7;margin-bottom:0.75rem;">
                For high traffic, self-host Nominatim (free geocoding, Nigeria OSM ~120MB, ~2hr import) and OSRM (free routing, ~30min processing) on your own VPS. Then update <code style="font-family:'JetBrains Mono',monospace;font-size:0.8rem;">GeoService.php</code> to point to <code style="font-family:'JetBrains Mono',monospace;font-size:0.8rem;">http://localhost:8080</code> and <code style="font-family:'JetBrains Mono',monospace;font-size:0.8rem;">http://localhost:5000</code> respectively. After that: zero external dependencies, unlimited throughput.
            </p>
            <div class="code-block" style="position:static;font-size:0.73rem;">
<pre style="color:#ccc;"><span style="color:#555"># Self-host Nominatim (geocoding)</span>
docker run -e PBF_URL=https://download.geofabrik.de/africa/nigeria-latest.osm.pbf \
  -p 8080:8080 mediagis/nominatim:4.4

<span style="color:#555"># Self-host OSRM (routing)</span>
wget https://download.geofabrik.de/africa/nigeria-latest.osm.pbf
docker run -t -v $(pwd):/data osrm/osrm-backend osrm-extract -p /opt/car.lua /data/nigeria-latest.osm.pbf
docker run -t -i -p 5000:5000 -v $(pwd):/data osrm/osrm-backend osrm-routed --algorithm mld /data/nigeria-latest.osrm</pre>
            </div>
        </div>
    </div>
</section>
