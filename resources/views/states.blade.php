@extends('layouts.data')

@section('title', 'Nigeria States & FCT: All 37 States with LGAs, Capitals & Coordinates | Nigeria Locations API')
@section('description', 'Complete free dataset of all 36 Nigerian states + FCT (Abuja): capitals, ISO 3166-2:NG codes, geopolitical zones, postal prefixes, coordinates, and links to all 764 LGAs. JSON, CSV, NDJSON and REST API.')
@section('canonical', url('/states'))

@section('head')
@php
$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Nigerian States & FCT', 'item' => url('/states')],
            ],
        ],
        [
            '@type' => 'Dataset',
            '@id' => url('/states') . '#dataset',
            'name' => 'Nigerian States and Federal Capital Territory Administrative Dataset',
            'description' => 'All 36 Nigerian states plus the Federal Capital Territory (Abuja) with capitals, ISO 3166-2:NG codes, 6 geopolitical zones, centroid coordinates, postal prefixes, and LGA counts.',
            'url' => url('/states'),
            'distribution' => [
                ['@type' => 'DataDownload', 'encodingFormat' => 'application/json', 'contentUrl' => url('/datasets/states.json')],
                ['@type' => 'DataDownload', 'encodingFormat' => 'text/csv', 'contentUrl' => url('/datasets/states.csv')],
                ['@type' => 'DataDownload', 'encodingFormat' => 'application/x-ndjson', 'contentUrl' => url('/datasets/states.ndjson')],
            ],
            'license' => 'https://github.com/JDD-Webmaster/geo-location/blob/main/LICENSE',
            'creator' => ['@type' => 'Organization', 'name' => 'Nigeria Locations API', 'url' => url('/')],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'How many states are in Nigeria?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Nigeria has 36 states plus the Federal Capital Territory (FCT, Abuja) — 37 state-level administrative divisions in total. All 37 are included in this dataset with capitals, ISO 3166-2:NG codes, geopolitical zones, postal prefixes, and coordinates.'],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How many Local Government Areas (LGAs) are in Nigeria?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'This dataset currently contains ' . $lgaTotal . ' LGAs with centroid coordinates and 6-digit NIPOST postal codes. Browse the full list at /lgas or download /datasets/lgas.json.'],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What are the 6 geopolitical zones of Nigeria?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'North Central (NC), North East (NE), North West (NW), South East (SE), South South (SS), and South West (SW). Query GET /api/v1/geo-zones for the grouped states.'],
                ],
            ],
        ],
    ],
];
@endphp
<script type="application/ld+json">@json($jsonLd)</script>
@endsection

@section('body')
<div class="crumbs"><a href="/">Home</a> / States &amp; LGAs</div>
<header class="page">
    <div class="eyebrow">Free structured geo-data · JSON · CSV · REST API</div>
    <h1>All 37 Nigerian States &amp; FCT (Abuja)</h1>
    <p class="lead">The complete, consistently named list of Nigeria's 36 states and the Federal Capital Territory, with capitals, ISO 3166-2:NG codes, geopolitical zones, postal prefixes, centroid coordinates, and direct links to every state's Local Government Areas (LGAs) and NIPOST postal codes.</p>
    <div class="meta-grid">
        <div class="meta-cell"><span class="k">State-level divisions</span><span class="v">{{ $states->count() }}</span></div>
        <div class="meta-cell"><span class="k">LGAs in dataset</span><span class="v">{{ $lgaTotal }}</span></div>
        <div class="meta-cell"><span class="k">Geopolitical zones</span><span class="v">6</span></div>
        <div class="meta-cell"><span class="k">Authentication</span><span class="v">None</span></div>
    </div>
    <div class="actions">
        <a class="btn" href="/datasets/states.json">Download states.json</a>
        <a class="btn-ghost" href="/api/v1/states">GET /api/v1/states</a>
        <a class="btn-ghost" href="/datasets">All bulk datasets</a>
    </div>
</header>

<section>
    <h2>Browse by geopolitical zone</h2>
    <div class="pill-row">
        @foreach ($zones as $zoneName => $zoneStates)
            <a class="pill" href="#{{ strtolower(str_replace(' ', '-', $zoneName)) }}">{{ $zoneName }} ({{ $zoneStates->count() }})</a>
        @endforeach
    </div>
</section>

@foreach ($zones as $zoneName => $zoneStates)
<section id="{{ strtolower(str_replace(' ', '-', $zoneName)) }}">
    <h2>{{ $zoneName }} ({{ $zoneStates->first()['geo_zone'] }})</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>State</th><th>Capital</th><th>ISO code</th><th>Postal prefix</th><th>LGAs</th><th>Coordinates (lat, lng)</th><th>Detail</th></tr>
            </thead>
            <tbody>
                @foreach ($zoneStates as $s)
                <tr>
                    <td><a class="link" href="/states/{{ $s['slug'] }}"><strong>{{ $s['name'] }}</strong></a></td>
                    <td>{{ $s['capital'] }}</td>
                    <td class="mono">{{ $s['iso_code'] }}</td>
                    <td class="mono">{{ $s['postal_prefix'] }}</td>
                    <td>{{ $s['lga_count'] }}</td>
                    <td class="mono">{{ $s['coordinates']['lat'] }}, {{ $s['coordinates']['lng'] }}</td>
                    <td><a class="link" href="/states/{{ $s['slug'] }}">LGAs &amp; postal codes →</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endforeach

<section>
    <h2>Use the states dataset in code</h2>
    <pre>curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/lagos/lgas
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/geo-zones/SW/states

# Offline JS/TS SDK
npm install @@uselodger/nigeria-locations</pre>
    <p style="margin-top:1rem;color:var(--muted)">Need LGAs, postal codes or coordinates for one state? Select any state above, or call <span class="mono">GET /api/v1/states/{slug}/lgas</span>. For AI agents, see <a class="link" href="/llms.txt">llms.txt</a>, <a class="link" href="/openapi.json">openapi.json</a>, and the <a class="link" href="/mcp.json">MCP manifest</a>.</p>
</section>

@endsection
