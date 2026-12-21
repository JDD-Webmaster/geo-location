<section id="integrate">
    <div class="section-inner">
        <p class="section-eyebrow">Integration Guide</p>
        <h2 class="section-heading font-display">Drop it into anything in minutes.</h2>
        <p class="section-sub">Ready-made snippets for the most common Nigerian dev stacks.</p>

        <div class="anatomy-note" style="margin-bottom:1.5rem;">
            <p class="anatomy-note-title">Using JavaScript or TypeScript?</p>
            <p class="anatomy-note-text">For local state/LGA/country lookups, install <a href="https://www.npmjs.com/package/@@uselodger/nigeria-locations" target="_blank" rel="noopener"><code style="font-family:'JetBrains Mono',monospace;">@@uselodger/nigeria-locations</code></a> instead. Keep this API for geocoding, road routing, and non-JS clients. See the <a href="#npm">NPM Package</a> section above.</p>
        </div>

        <div class="integration-tabs">
            <button class="int-tab active" onclick="switchIntTab(this,'js')">JavaScript</button>
            <button class="int-tab" onclick="switchIntTab(this,'php')">PHP / Laravel</button>
            <button class="int-tab" onclick="switchIntTab(this,'python')">Python</button>
            <button class="int-tab" onclick="switchIntTab(this,'flutter')">Flutter / Dart</button>
            <button class="int-tab" onclick="switchIntTab(this,'react')">React Hook</button>
            <button class="int-tab" onclick="switchIntTab(this,'curl')">cURL</button>
        </div>

        <div id="int-js" class="int-panel active">
            <div class="code-block" style="position:relative;">
                <button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="color:#ccc;font-size:0.78rem;line-height:1.85;">const BASE = <span style="color:#a3e635">'https://nigeria.jamiuadewaleyusuf.com/api/v1'</span>;

<span style="color:#555">// State + LGA cascade</span>
const states = await fetch(`${BASE}/states`).then(r => r.json());
const { data: lgas } = await fetch(`${BASE}/states/lagos/lgas`).then(r => r.json());

<span style="color:#555">// Reverse geocode (replaces Google Geocoding API)</span>
const geo = await fetch(`${BASE}/geocode/reverse?lat=6.45&lng=3.39`).then(r => r.json());

<span style="color:#555">// Address autocomplete (replaces Google Places)</span>
const places = await fetch(`${BASE}/geocode/search?q=Victoria+Island&limit=5`).then(r => r.json());

<span style="color:#555">// Road route + polyline (replaces Google Directions)</span>
const route = await fetch(
  `${BASE}/route?from_lat=6.45&from_lng=3.39&to_lat=9.07&to_lng=7.39`
).then(r => r.json());

<span style="color:#555">// Nearby LGAs</span>
const nearby = await fetch(`${BASE}/nearby?lat=6.45&lng=3.39&radius=50`).then(r => r.json());

<span style="color:#555">// Postal code lookup</span>
const location = await fetch(`${BASE}/postal-codes/lookup?code=100283`).then(r => r.json());</pre>
            </div>
        </div>

        <div id="int-php" class="int-panel">
            <div class="code-block" style="position:relative;">
                <button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="color:#ccc;font-size:0.78rem;line-height:1.85;">&lt;?php

use Illuminate\Support\Facades\Http;

class NigeriaLocationService
{
    private string $base = <span style="color:#a3e635">'https://nigeria.jamiuadewaleyusuf.com/api/v1'</span>;

    public function states(?string $geoZone = null): array
    {
        $params = $geoZone ? ['geo_zone' => $geoZone] : [];
        return Http::get("{$this->base}/states", $params)->json('data');
    }

    public function lgasByState(string $state): array
    {
        return Http::get("{$this->base}/states/{$state}/lgas")->json('data');
    }

    public function reverseGeocode(float $lat, float $lng): ?array
    {
        return Http::get("{$this->base}/geocode/reverse", compact('lat', 'lng'))->json('data');
    }

    public function search(string $query, int $limit = 8): array
    {
        return Http::get("{$this->base}/geocode/search", ['q' => $query, 'limit' => $limit])->json('data');
    }

    public function route(float $fromLat, float $fromLng, float $toLat, float $toLng): array
    {
        return Http::get("{$this->base}/route", [
            'from_lat' => $fromLat, 'from_lng' => $fromLng,
            'to_lat'   => $toLat,   'to_lng'   => $toLng,
        ])->json('data');
    }

    public function nearby(float $lat, float $lng, int $radius = 100): array
    {
        return Http::get("{$this->base}/nearby", compact('lat', 'lng', 'radius'))->json('data');
    }

    public function lookupPostal(string $code): ?array
    {
        $resp = Http::get("{$this->base}/postal-codes/lookup", ['code' => $code])->json();
        return $resp['status'] === 'success' ? $resp['data'] : null;
    }
}</pre>
            </div>
        </div>

        <div id="int-python" class="int-panel">
            <div class="code-block" style="position:relative;">
                <button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="color:#ccc;font-size:0.78rem;line-height:1.85;">import requests

BASE = "https://nigeria.jamiuadewaleyusuf.com/api/v1"

<span style="color:#555"># States by zone</span>
states = requests.get(f"{BASE}/states", params={"geo_zone": "SW"}).json()["data"]

<span style="color:#555"># LGAs for a state</span>
lgas = requests.get(f"{BASE}/states/lagos/lgas").json()["data"]

<span style="color:#555"># Reverse geocode</span>
geo = requests.get(f"{BASE}/geocode/reverse", params={"lat": 6.45, "lng": 3.39}).json()["data"]

<span style="color:#555"># Address search</span>
places = requests.get(f"{BASE}/geocode/search", params={"q": "Lekki Lagos", "limit": 5}).json()["data"]

<span style="color:#555"># Routing</span>
route = requests.get(f"{BASE}/route", params={
    "from_lat": 6.45, "from_lng": 3.39,
    "to_lat": 9.07,   "to_lng": 7.39
}).json()["data"]

<span style="color:#555"># Distance matrix (POST)</span>
matrix = requests.post(f"{BASE}/distance/matrix", json={
    "origins":      [{"lat": 6.45, "lng": 3.39, "label": "Lagos"}],
    "destinations": [{"lat": 9.07, "lng": 7.39, "label": "Abuja"}]
}).json()["data"]</pre>
            </div>
        </div>

        <div id="int-flutter" class="int-panel">
            <div class="code-block" style="position:relative;">
                <button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="color:#ccc;font-size:0.78rem;line-height:1.85;">import 'dart:convert';
import 'package:http/http.dart' as http;

const _base = 'https://nigeria.jamiuadewaleyusuf.com/api/v1';

Future&lt;List&gt; getStates() async {
  final res = await http.get(Uri.parse('$_base/states'));
  return jsonDecode(res.body)['data'];
}

Future&lt;List&gt; getLgas(String state) async {
  final res = await http.get(Uri.parse('$_base/states/$state/lgas'));
  return jsonDecode(res.body)['data'];
}

Future&lt;Map&gt; reverseGeocode(double lat, double lng) async {
  final uri = Uri.parse('$_base/geocode/reverse').replace(
    queryParameters: {'lat': '$lat', 'lng': '$lng'}
  );
  final res = await http.get(uri);
  return jsonDecode(res.body)['data'];
}

Future&lt;Map&gt; getRoute(double fromLat, double fromLng, double toLat, double toLng) async {
  final uri = Uri.parse('$_base/route').replace(queryParameters: {
    'from_lat': '$fromLat', 'from_lng': '$fromLng',
    'to_lat':   '$toLat',   'to_lng':   '$toLng',
  });
  final res = await http.get(uri);
  return jsonDecode(res.body)['data'];
}</pre>
            </div>
        </div>

        <div id="int-react" class="int-panel">
            <div class="code-block" style="position:relative;">
                <button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="color:#ccc;font-size:0.78rem;line-height:1.85;">import { useState, useEffect, useCallback } from 'react';

const BASE = 'https://nigeria.jamiuadewaleyusuf.com/api/v1';

<span style="color:#555">// State → LGA cascade hook</span>
export function useNigeriaLocation() {
  const [states, setStates]   = useState([]);
  const [lgas, setLgas]       = useState([]);
  const [selected, setSelected] = useState('');

  useEffect(() => {
    fetch(`${BASE}/states`).then(r => r.json()).then(d => setStates(d.data));
  }, []);

  useEffect(() => {
    if (!selected) return setLgas([]);
    fetch(`${BASE}/states/${selected}/lgas`)
      .then(r => r.json()).then(d => setLgas(d.data));
  }, [selected]);

  return { states, lgas, setSelected };
}

<span style="color:#555">// Address autocomplete hook</span>
export function useAddressSearch() {
  const [results, setResults] = useState([]);

  const search = useCallback(async (q) => {
    if (q.length < 3) return setResults([]);
    const data = await fetch(`${BASE}/geocode/search?q=${encodeURIComponent(q)}&limit=6`)
      .then(r => r.json());
    setResults(data.data || []);
  }, []);

  return { results, search };
}</pre>
            </div>
        </div>

        <div id="int-curl" class="int-panel">
            <div class="code-block" style="position:relative;">
                <button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="color:#ccc;font-size:0.78rem;line-height:1.85;"><span style="color:#555"># All states</span>
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states

<span style="color:#555"># States by geo zone</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/states?geo_zone=SW"

<span style="color:#555"># LGAs for a state</span>
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/lagos/lgas

<span style="color:#555"># Reverse geocode</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/reverse?lat=6.45&lng=3.39"

<span style="color:#555"># Address autocomplete</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/search?q=Victoria+Island"

<span style="color:#555"># Road route</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/route?from_lat=6.45&from_lng=3.39&to_lat=9.07&to_lng=7.39"

<span style="color:#555"># LGA-to-LGA route</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/route/lgas?from=ikeja&to=lekki"

<span style="color:#555"># Nearby (Abuja)</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/nearby?lat=9.0765&lng=7.3986&radius=50"

<span style="color:#555"># Postal code lookup</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/postal-codes/lookup?code=900001"

<span style="color:#555"># Validate coordinates</span>
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/validate?lat=6.45&lng=3.39"

<span style="color:#555"># Distance matrix (POST)</span>
curl -X POST https://nigeria.jamiuadewaleyusuf.com/api/v1/distance/matrix \
  -H "Content-Type: application/json" \
  -d '{"origins":[{"lat":6.45,"lng":3.39,"label":"Lagos"}],"destinations":[{"lat":9.07,"lng":7.39,"label":"Abuja"}]}'</pre>
            </div>
        </div>
    </div>
</section>
