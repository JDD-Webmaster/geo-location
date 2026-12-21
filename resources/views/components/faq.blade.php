<section id="faq" class="alt-bg">
    <div class="section-inner">
        <p class="section-eyebrow">FAQ</p>
        <h2 class="section-heading font-display">Common questions.</h2>

        <div class="faq-list">
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Is this really free? No API key, no registration?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Yes, completely free and completely open. No registration, no API key, no rate limit headers to manage. Just make the request. If this API helps your product, share it with other Nigerian developers — that's the only ask.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Is there a JavaScript/TypeScript package?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Yes. Install <a href="https://www.npmjs.com/package/@@uselodger/nigeria-locations" target="_blank" rel="noopener"><code>@@uselodger/nigeria-locations</code></a> for offline states, LGAs, countries, postal codes, and geo helpers. The npm README is the full reference. Keep this API for geocoding, road routing, and non-JS clients.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Where does the data come from?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    State and LGA names come from the Nigerian Federal Government's official classification. Coordinates are centroid points from GeoNames and OpenStreetMap. Postal codes follow the official NIPOST 6-digit format. ISO codes are from ISO 3166-2:NG. Geopolitical zones are the Federal Government's standard 6-zone classification. Global countries/states come from Countries States Cities Database under ODbL v1.0; full notices ship with the npm package.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    How accurate are the coordinates?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Coordinates represent the centroid of each LGA's major town or headquarters — not the geographic center of the LGA polygon. They are accurate enough for proximity search, map pins, zone calculations, and routing. For precision polygon-level LGA boundaries you would need a GeoJSON shapefile from a GIS source.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Can I self-host this for my team or company?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Absolutely. It is a standard Laravel 12 application. Clone the repo, run <code>php artisan migrate && php artisan db:seed</code>, and you have a private instance with no external dependencies. This is the recommended approach for teams with strict data residency requirements or high traffic needs.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    How do I build a state → LGA cascade dropdown?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Fetch <code>/api/v1/states</code> on page load to populate the state dropdown. When a user selects a state, fetch <code>/api/v1/states/{slug}/lgas</code> to populate the LGA dropdown. Both responses are fast enough for real-time use without client-side caching. See the React hook in the Integration Guide for a ready-made implementation.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Does this replace Google Maps completely?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    For most Nigerian product use cases — address forms, delivery radius, map rendering, autocomplete, routing, reverse geocoding — yes, completely and at zero cost. The exceptions are real-time traffic, Street View, business/POI listings, and consumer voice navigation. See the Scope section for the full breakdown and decision guide.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    What powers the geocoding and routing?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Geocoding (reverse and forward) uses Nominatim — the open-source geocoder built on OpenStreetMap data, no API key required. Routing uses OSRM (Open Source Routing Machine) on the public demo server. All external calls are cached aggressively (geocoding 24h, routing 30min) and wrapped with local fallbacks, so the API never fails hard if they are temporarily unavailable.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    Are there any CORS restrictions?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    CORS is fully open — you can call this API directly from browser JavaScript, React, Vue, Flutter Web, or any frontend without a proxy. If you are building a high-traffic application, consider self-hosting to avoid depending on external uptime.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    What is the uptime / SLA?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    This is a community resource hosted on a Contabo VPS monitored with Uptime Kuma. There is no formal SLA or uptime commitment. For production applications: cache state and LGA responses locally (they almost never change), and consider self-hosting your own instance for anything customer-facing. The original 9 endpoints (states, LGAs, geo-zones, postal, nearby) are 100% local DB — they work regardless of whether Nominatim or OSRM are reachable.
                </div>
            </div>

            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)">
                    What is the /nearby endpoint useful for practically?
                    <span class="faq-icon">+</span>
                </button>
                <div class="faq-a">
                    Common uses: checking if a customer address is within your delivery radius (set radius to your max km, check if result count > 0), finding the nearest service agent to a user, sorting property listings by proximity to a search point, and "stores near you" features. Pass <code>type=state</code> to find nearest states instead of LGAs. For pre-built convenience, use <code>/lgas/{slug}/nearby-lgas</code> to find all LGAs surrounding a known LGA without needing raw coordinates.
                </div>
            </div>
        </div>
    </div>
</section>
