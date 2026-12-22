@extends('layouts.data')

@section('title', $state['name'] . ' State: ' . $state['lga_count'] . ' LGAs, Postal Codes & Coordinates | Nigeria Locations API')
@section('description', 'Complete list of ' . $state['lga_count'] . ' Local Government Areas (LGAs) in ' . $state['name'] . ' (' . $state['iso_code'] . '), capital ' . $state['capital'] . ', ' . $state['geo_zone_full'] . ' geopolitical zone, with centroid GPS coordinates and NIPOST postal codes. Free JSON/CSV download and REST API.')
@section('canonical', url('/states/' . $state['slug']))

@section('head')
@php
$stateUrl = url('/states/' . $state['slug']);
$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'States & LGAs', 'item' => url('/states')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $state['name'], 'item' => $stateUrl],
            ],
        ],
        [
            '@type' => 'Dataset',
            '@id' => $stateUrl . '#dataset',
            'name' => $state['name'] . ' Local Government Areas (LGAs) Dataset',
            'description' => 'All ' . $lgas->count() . ' LGAs in ' . $state['name'] . ' state, with centroid coordinates and 6-digit NIPOST postal codes.',
            'url' => $stateUrl,
            'temporalCoverage' => 'current',
            'spatialCoverage' => [
                '@type' => 'Place',
                'name' => $state['name'] . ', Nigeria',
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $state['coordinates']['lat'],
                    'longitude' => $state['coordinates']['lng'],
                ],
            ],
            'distribution' => [
                ['@type' => 'DataDownload', 'encodingFormat' => 'application/json', 'contentUrl' => url('/api/v1/states/' . $state['slug'] . '/lgas')],
                ['@type' => 'DataDownload', 'encodingFormat' => 'text/csv', 'contentUrl' => url('/datasets/lgas.csv?state=' . $state['slug'])],
            ],
            'license' => 'https://github.com/JDD-Webmaster/geo-location/blob/main/LICENSE',
            'creator' => ['@type' => 'Organization', 'name' => 'Nigeria Locations API', 'url' => url('/')],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'How many LGAs are in ' . $state['name'] . ' State?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'This dataset contains ' . $lgas->count() . ' Local Government Areas in ' . $state['name'] . '. Each entry includes a slug, centroid latitude/longitude, and a 6-digit NIPOST postal code.'],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What is the capital and ISO code of ' . $state['name'] . '?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $state['capital'] . ' is the capital of ' . $state['name'] . '. Its ISO 3166-2:NG code is ' . $state['iso_code'] . ', its postal prefix is ' . $state['postal_prefix'] . ', and it belongs to the ' . $state['geo_zone_full'] . ' (' . $state['geo_zone'] . ') geopolitical zone.'],
                ],
            ],
        ],
    ],
];
@endphp
<script type="application/ld+json">@json($jsonLd)</script>
@endsection

@section('body')
<div class="crumbs"><a href="/">Home</a> / <a href="/states">States &amp; LGAs</a> / {{ $state['name'] }}</div>
<header class="page">
    <div class="eyebrow">{{ $state['geo_zone_full'] }} · {{ $state['iso_code'] }} · Nigeria</div>
    <h1>{{ $state['name'] }} State — LGAs, Postal Codes &amp; Coordinates</h1>
    <p class="lead">{{ $state['name'] }} is a Nigerian {{ $state['geo_zone_full'] }} state with capital {{ $state['capital'] }}. Explore all {{ $lgas->count() }} Local Government Areas below with centroid GPS coordinates and NIPOST 6-digit postal codes, ready for address forms, KYC, delivery zones, and mapping.</p>
    <div class="meta-grid">
        <div class="meta-cell"><span class="k">Capital</span><span class="v">{{ $state['capital'] }}</span></div>
        <div class="meta-cell"><span class="k">LGAs</span><span class="v">{{ $lgas->count() }}</span></div>
        <div class="meta-cell"><span class="k">ISO 3166-2:NG</span><span class="v">{{ $state['iso_code'] }}</span></div>
        <div class="meta-cell"><span class="k">Geopolitical zone</span><span class="v">{{ $state['geo_zone_full'] }} ({{ $state['geo_zone'] }})</span></div>
        <div class="meta-cell"><span class="k">Postal prefix</span><span class="v">{{ $state['postal_prefix'] }}</span></div>
        <div class="meta-cell"><span class="k">Centroid</span><span class="v">{{ $state['coordinates']['lat'] }}, {{ $state['coordinates']['lng'] }}</span></div>
    </div>
    <div class="actions">
        <a class="btn" href="/api/v1/states/{{ $state['slug'] }}/lgas">Get LGAs as JSON</a>
        <a class="btn-ghost" href="/datasets/lgas.csv?state={{ $state['slug'] }}">Download CSV</a>
        <a class="btn-ghost" href="/api/v1/states/{{ $state['slug'] }}/bounds">Map bounds</a>
        <a class="btn-ghost" href="/api/v1/nearby?lat={{ $state['coordinates']['lat'] }}&lng={{ $state['coordinates']['lng'] }}&radius=50">Nearby LGAs</a>
    </div>
</header>

<section>
    <h2>All {{ $lgas->count() }} LGAs in {{ $state['name'] }}</h2>
    <p style="color:var(--muted)">Coordinates represent the centroid of each LGA's major town or headquarters. Postal codes follow the NIPOST 6-digit format.</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>LGA name</th><th>Slug</th><th>NIPOST postal code</th><th>Latitude</th><th>Longitude</th></tr>
            </thead>
            <tbody>
                @foreach ($lgas as $index => $lga)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $lga['name'] }}</strong></td>
                    <td class="mono">{{ $lga['slug'] }}</td>
                    <td class="mono">{{ $lga['postal_code'] }}</td>
                    <td class="mono">{{ $lga['coordinates']['lat'] }}</td>
                    <td class="mono">{{ $lga['coordinates']['lng'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section>
    <h2>API &amp; SDK for {{ $state['name'] }}</h2>
    <pre># LGA list for {{ $state['name'] }}
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/states/{{ $state['slug'] }}/lgas"

# Reverse postal code lookup
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/postal-codes/lookup?code={{ $lgas->first()['postal_code'] ?? '100283' }}"

# Offline JS/TS SDK
import { getState, getLgas } from '@@uselodger/nigeria-locations';
getState('{{ $state['slug'] }}');
getLgas({ state: '{{ $state['name'] }}' });</pre>
    <p style="margin-top:1rem;color:var(--muted)">State centroid bounding box (derived from LGA coordinates): south {{ $bounds['south'] }}, north {{ $bounds['north'] }}, west {{ $bounds['west'] }}, east {{ $bounds['east'] }}. For AI agents: <a class="link" href="/llms.txt">llms.txt</a> · <a class="link" href="/openapi.json">OpenAPI 3.0</a> · <a class="link" href="/mcp.json">MCP manifest</a>.</p>
</section>

<section>
    <h2>All Nigerian states</h2>
    <div class="pill-row">
        @foreach ($allStates as $s)
            <a class="pill" href="/states/{{ $s['slug'] }}" @if ($s['slug'] === $state['slug']) style="border-color:#0a0a0a;color:#0a0a0a;font-weight:600" @endif>{{ $s['name'] }}</a>
        @endforeach
    </div>
</section>
@endsection
