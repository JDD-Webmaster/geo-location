@extends('layouts.data')

@section('title', $query !== '' ? "Search results for \"{$query}\" — Nigerian States, LGAs & Postal Codes | Nigeria Locations API" : 'Search Nigerian States, LGAs, Postal Codes & Countries | Nigeria Locations API')
@section('description', 'Search all 37 Nigerian states, 764 LGAs, NIPOST postal codes, coordinates, 250 countries and 5,084 global states/provinces. Free, alias-aware location search API and dataset.')
@section('canonical', $query !== '' ? url('/search?q=' . urlencode($query)) : url('/search'))

@section('head')
@if ($query === '' || count($results) === 0)
    <meta name="robots" content="noindex, follow, max-snippet:-1">
@endif
@php
$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Search', 'item' => url('/search')],
            ],
        ],
        [
            '@type' => 'SearchResultsPage',
            'name' => $query !== '' ? 'Search: ' . $query : 'Location Search',
            'url' => url('/search') . ($query !== '' ? '?q=' . urlencode($query) : ''),
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => count($results),
                'itemListElement' => array_map(
                    fn ($i, $r) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'name' => $r['name'] . ($r['parent'] ? ' (' . $r['parent'] . ')' : ''),
                        'url' => $r['type'] === 'state' ? url('/states/' . $r['slug'])
                            : ($r['parent'] ? url('/states/' . \Illuminate\Support\Str::slug($r['parent'])) : url('/datasets')),
                    ],
                    array_keys($results),
                    $results
                ),
            ],
        ],
    ],
];
@endphp
<script type="application/ld+json">@json($jsonLd)</script>
@endsection

@section('body')
<div class="crumbs"><a href="/">Home</a> / Search</div>
<header class="page">
    <div class="eyebrow">Unified location search</div>
    <h1>Search Nigerian Locations</h1>
    <p class="lead">Find states, LGAs, NIPOST postal codes, coordinates, countries and global states/provinces. Handles spelling variants such as <em>Akwa-Ibom</em>, <em>Cross-River</em>, and <em>Abuja</em>.</p>
    <form action="/search" method="GET" style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:1.5rem;max-width:680px">
        <input type="search" name="q" value="{{ $query }}" placeholder="e.g. Agege, Lagos, 100283, Akwa-Ibom, NG-LA" minlength="2" required style="flex:1;min-width:220px;padding:.7rem .9rem;border:1px solid var(--border);border-radius:6px;font:inherit">
        <select name="type" style="padding:.7rem .9rem;border:1px solid var(--border);border-radius:6px;font:inherit">
            @foreach (['all' => 'All types', 'state' => 'States', 'lga' => 'LGAs', 'country' => 'Countries', 'country_state' => 'Global states'] as $key => $label)
                <option value="{{ $key }}" @if ($type === $key) selected @endif>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn" style="border:none;cursor:pointer">Search</button>
    </form>
</header>

<section>
    @if ($query === '')
        <h2>Try a search</h2>
        <div class="pill-row">
            @foreach (['Lagos', 'Agege', '100283', 'Akwa-Ibom', 'FCT', 'Victoria Island', ' NG '] as $example)
                <a class="pill" href="/search?q={{ urlencode(trim($example)) }}">{{ trim($example) }}</a>
            @endforeach
        </div>
        <p style="margin-top:1.25rem;color:var(--muted)">Or browse <a class="link" href="/states">all 37 states &amp; FCT</a> and <a class="link" href="/datasets">bulk datasets</a>.</p>
    @else
        <h2>{{ count($results) }} result{{ count($results) === 1 ? '' : 's' }} for "{{ $query }}"</h2>
        @if (count($results) === 0)
            <p style="color:var(--muted)">No matches found. Try a shorter term, or browse <a class="link" href="/states">all 37 states</a>.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Result</th><th>Type</th><th>Parent / region</th><th>Code / postal</th><th>Coordinates</th><th>Open</th></tr></thead>
                    <tbody>
                        @foreach ($results as $r)
                        @php
                            $href = $r['type'] === 'state'
                                ? '/states/' . $r['slug']
                                : ($r['parent'] ? '/states/' . \Illuminate\Support\Str::slug($r['parent']) : '/datasets');
                        @endphp
                        <tr>
                            <td><strong>{{ $r['name'] }}</strong></td>
                            <td class="mono">{{ $r['type'] }}</td>
                            <td>{{ $r['parent'] ?? '—' }}</td>
                            <td class="mono">{{ $r['code'] ?? '—' }}</td>
                            <td class="mono">{{ $r['coordinates']['lat'] ?? '' }}, {{ $r['coordinates']['lng'] ?? '' }}</td>
                            <td><a class="link" href="{{ $href }}">View →</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <pre>curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/search?q={{ urlencode($query) }}"</pre>
        @endif
    @endif
</section>
@endsection
