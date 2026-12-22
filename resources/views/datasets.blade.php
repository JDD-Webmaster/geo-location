@extends('layouts.data')

@section('title', 'Free Nigerian Location Datasets: States, LGAs, Countries — JSON, CSV, NDJSON')
@section('description', 'Download complete Nigerian states, LGAs, postal codes, coordinates, 250 global countries and 5,084 global states/provinces as JSON, CSV or NDJSON. No API key, no registration, MIT/ODbL licensed.')
@section('canonical', url('/datasets'))

@section('head')
@php
$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Bulk Datasets', 'item' => url('/datasets')],
            ],
        ],
        [
            '@type' => 'Dataset',
            '@id' => url('/datasets') . '#nigeria',
            'name' => 'Nigeria Locations Combined Administrative Dataset',
            'description' => 'All 37 Nigerian states + FCT and ' . $counts['lgas'] . ' LGAs with centroid coordinates, NIPOST postal codes, capitals, ISO codes, and geopolitical zones. Plus 250 global countries and ' . $counts['country-states'] . ' global states/provinces.',
            'url' => url('/datasets'),
            'distribution' => [
                ['@type' => 'DataDownload', 'encodingFormat' => 'application/json', 'contentUrl' => url('/datasets/nigeria.json')],
            ],
            'license' => 'https://github.com/JDD-Webmaster/geo-location/blob/main/LICENSE',
            'creator' => ['@type' => 'Organization', 'name' => 'Nigeria Locations API', 'url' => url('/')],
        ],
    ],
];
@endphp
<script type="application/ld+json">@json($jsonLd)</script>
@endsection

@section('body')
<div class="crumbs"><a href="/">Home</a> / Bulk Datasets</div>
<header class="page">
    <div class="eyebrow">No auth · No rate limits · Open CORS</div>
    <h1>Download Nigerian &amp; Global Location Datasets</h1>
    <p class="lead">Plain, ready-to-use data files for spreadsheets, databases, RAG pipelines, LLM tools, and offline apps. Every file is generated from the same authoritative source that powers the REST API and the <span class="mono">@@uselodger/nigeria-locations</span> npm package.</p>
</header>

<section>
    <h2>Available datasets</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Dataset</th><th>Records</th><th>Formats</th><th>Contents</th></tr></thead>
            <tbody>
                <tr><td><strong>nigeria</strong></td><td>{{ $counts['states'] + $counts['lgas'] }}</td><td class="mono"><a class="link" href="/datasets/nigeria.json">JSON</a></td><td>Combined states + LGAs</td></tr>
                <tr><td><strong>states</strong></td><td>{{ $counts['states'] }}</td><td class="mono"><a class="link" href="/datasets/states.json">JSON</a> · <a class="link" href="/datasets/states.ndjson">NDJSON</a> · <a class="link" href="/datasets/states.csv">CSV</a></td><td>36 states + FCT, capitals, ISO codes, zones, coordinates</td></tr>
                <tr><td><strong>lgas</strong></td><td>{{ $counts['lgas'] }}</td><td class="mono"><a class="link" href="/datasets/lgas.json">JSON</a> · <a class="link" href="/datasets/lgas.ndjson">NDJSON</a> · <a class="link" href="/datasets/lgas.csv">CSV</a></td><td>LGAs with centroid coordinates + NIPOST postal codes</td></tr>
                <tr><td><strong>countries</strong></td><td>{{ $counts['countries'] }}</td><td class="mono"><a class="link" href="/datasets/countries.json">JSON</a> · <a class="link" href="/datasets/countries.ndjson">NDJSON</a> · <a class="link" href="/datasets/countries.csv">CSV</a></td><td>ISO2/ISO3, phone codes, currency, capital, timezones</td></tr>
                <tr><td><strong>country-states</strong></td><td>{{ $counts['country-states'] }}</td><td class="mono"><a class="link" href="/datasets/country-states.json">JSON</a> · <a class="link" href="/datasets/country-states.ndjson">NDJSON</a> · <a class="link" href="/datasets/country-states.csv">CSV</a></td><td>Global states/provinces with coordinates</td></tr>
            </tbody>
        </table>
    </div>
    <p style="margin-top:1rem;color:var(--muted)">Filter with <span class="mono">?state=lagos</span> on <span class="mono">lgas</span> or <span class="mono">?geo_zone=SW</span> on <span class="mono">states</span> (e.g. <a class="link" href="/datasets/lgas.csv?state=lagos">/datasets/lgas.csv?state=lagos</a>).</p>
</section>

<section>
    <h2>Sample records</h2>
    <h3>Global state/province record</h3>
    <pre>@json($sampleCountryState)</pre>
    <h3 style="margin-top:1.5rem">Country record (Nigeria)</h3>
    <pre>@json($sampleCountry)</pre>
</section>

<section>
    <h2>Machine-readable docs &amp; agent tooling</h2>
    <div class="actions">
        <a class="btn-ghost" href="/openapi.json">OpenAPI 3.0 spec</a>
        <a class="btn-ghost" href="/llms.txt">llms.txt</a>
        <a class="btn-ghost" href="/llms-full.txt">llms-full.txt</a>
        <a class="btn-ghost" href="/mcp.json">MCP tool manifest</a>
        <a class="btn-ghost" href="/api/v1/meta">/api/v1/meta</a>
    </div>
    <p style="margin-top:1rem;color:var(--muted)">For AI agents: <span class="mono">npx -y @@uselodger/nigeria-mcp</span> starts a local zero-dependency MCP server with 13 offline tools. For JS/TS apps: <span class="mono">npm install @@uselodger/nigeria-locations</span>.</p>
</section>
@endsection
