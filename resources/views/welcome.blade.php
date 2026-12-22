<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nigeria Locations API &amp; SDK — 37 States, 764 LGAs, Postal Codes &amp; Geocoding (Free, No Key)</title>
    <meta name="description" content="Free, open API, offline JS/TS SDK and MCP server for 36 Nigerian states + FCT, 764 LGAs, NIPOST postal codes, GPS coordinates, geo zones, 250 countries, geocoding, routing, and proximity search. No API key.">
    <meta name="keywords" content="Nigeria API, Nigerian states, LGA API, list of LGAs in Nigeria, postal codes Nigeria, Nigerian locations, geolocation Nigeria, Nigerian maps, geocoding Nigeria, NIPOST postal code API, Nigeria states JSON, Nigeria locations npm, MCP server Nigeria, llms.txt, @@uselodger/nigeria-locations">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Jamiu Adewale Yusuf">
    <link rel="canonical" href="https://nigeria.jamiuadewaleyusuf.com/">
    <link rel="alternate" type="application/json" title="OpenAPI 3.0 specification" href="/openapi.json">
    <link rel="alternate" type="text/plain" title="LLM documentation (llms.txt)" href="/llms.txt">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="/sitemap.xml">

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta name="theme-color" content="#0a0a0a">

    <meta property="og:title" content="Nigeria Locations API + NPM Package">
    <meta property="og:description" content="Free Nigerian geo-data API and npm package: states, LGAs, countries, coordinates, postal codes, routing, geocoding, proximity search.">
    <meta property="og:url" content="https://nigeria.jamiuadewaleyusuf.com">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nigeria Locations API">
    <meta property="og:locale" content="en_NG">
    <meta property="og:image" content="https://nigeria.jamiuadewaleyusuf.com/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Nigeria Locations API — free geo-data API and npm package">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Nigeria Locations API + NPM Package">
    <meta name="twitter:description" content="Free Nigerian geo-data API and npm package: states, LGAs, countries, coordinates, postal codes, routing, geocoding, proximity search.">
    <meta name="twitter:image" content="https://nigeria.jamiuadewaleyusuf.com/og-image.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @php
    $site = 'https://nigeria.jamiuadewaleyusuf.com';
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $site . '/#organization',
                'name' => 'Nigeria Locations API',
                'url' => $site,
                'logo' => $site . '/og-image.png',
                'description' => 'Free, open Nigerian and global geographic data infrastructure built by Jamiu Adewale Yusuf.',
                'founder' => ['@type' => 'Person', 'name' => 'Jamiu Adewale Yusuf', 'url' => 'https://jamiuadewaleyusuf.com'],
                'sameAs' => [
                    'https://github.com/JDD-Webmaster/geo-location',
                    'https://www.npmjs.com/package/@uselodger/nigeria-locations',
                    'https://jdd-webmaster.github.io/geo-location/',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $site . '/#website',
                'name' => 'Nigeria Locations API',
                'url' => $site,
                'inLanguage' => 'en',
                'publisher' => ['@id' => $site . '/#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => [
                        '@type' => 'EntryPoint',
                        'urlTemplate' => $site . '/search?q={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type' => 'WebAPI',
                '@id' => $site . '/#api',
                'name' => 'Nigeria Locations API',
                'description' => 'Free, keyless HTTP API for Nigerian states, LGAs, NIPOST postal codes, coordinates, geopolitical zones, global countries/states, geocoding, road routing, proximity search, and distance matrices.',
                'url' => $site . '/api/v1',
                'documentation' => 'https://jdd-webmaster.github.io/geo-location/',
                'termsOfService' => 'https://github.com/JDD-Webmaster/geo-location/blob/main/LICENSE',
                'provider' => ['@id' => $site . '/#organization'],
            ],
            [
                '@type' => 'Dataset',
                '@id' => $site . '/#dataset',
                'name' => 'Nigerian States, LGAs and Global Administrative Location Dataset',
                'description' => '37 Nigerian states + FCT, 764 LGAs with centroid coordinates and 6-digit NIPOST postal codes, 6 geopolitical zones, 250 global countries, and 5,084 global states/provinces.',
                'url' => $site . '/states',
                'distribution' => [
                    ['@type' => 'DataDownload', 'encodingFormat' => 'application/json', 'contentUrl' => $site . '/datasets/nigeria.json'],
                    ['@type' => 'DataDownload', 'encodingFormat' => 'text/csv', 'contentUrl' => $site . '/datasets/lgas.csv'],
                    ['@type' => 'DataDownload', 'encodingFormat' => 'application/json', 'contentUrl' => $site . '/datasets/countries.json'],
                ],
                'license' => 'https://github.com/JDD-Webmaster/geo-location/blob/main/LICENSE',
                'creator' => ['@id' => $site . '/#organization'],
            ],
            [
                '@type' => 'SoftwareApplication',
                '@id' => $site . '/#npm',
                'name' => '@uselodger/nigeria-locations',
                'applicationCategory' => 'DeveloperApplication',
                'operatingSystem' => 'Cross-platform (Node.js 18+)',
                'description' => 'Zero-dependency TypeScript/JavaScript SDK with offline Nigerian states, LGAs, postal codes, coordinates, 250 countries, 5,084 global states/provinces, and Haversine geo utilities.',
                'url' => 'https://www.npmjs.com/package/@uselodger/nigeria-locations',
                'downloadUrl' => 'npm install @uselodger/nigeria-locations',
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'NGN'],
                'author' => ['@id' => $site . '/#organization'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Is this really free? No API key, no registration?',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes, completely free and completely open. No registration, no API key, no rate limit headers to manage. Just make the request.'],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Is there a JavaScript/TypeScript package?',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Install @uselodger/nigeria-locations for offline states, LGAs, countries, postal codes, and geo helpers. Keep the hosted API for geocoding, road routing, and non-JS clients.'],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Does this API work with AI agents, LLMs, and MCP?',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. The API publishes llms.txt, llms-full.txt, a typed OpenAPI 3.0 spec at /openapi.json, a /api/v1/meta capability manifest, bulk /datasets downloads, and a zero-dependency MCP server package @uselodger/nigeria-mcp with 13 offline tools for AI assistants.'],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Where does the data come from?',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => "State and LGA names come from the Nigerian Federal Government's official classification. Coordinates are centroid points from GeoNames and OpenStreetMap. Postal codes follow the official NIPOST 6-digit format. ISO codes are from ISO 3166-2:NG. Geopolitical zones are the Federal Government's standard 6-zone classification. Global countries/states come from Countries States Cities Database under ODbL v1.0."],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Can I self-host this for my team or company?',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Absolutely. It is a standard Laravel 12 application. Clone the repo, run php artisan migrate && php artisan db:seed, and you have a private instance with no external dependencies.'],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'What powers the geocoding and routing?',
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Geocoding uses Nominatim, the open-source geocoder built on OpenStreetMap data, no API key required. Routing uses OSRM (Open Source Routing Machine) on the public demo server. All external calls are cached and wrapped with local fallbacks.'],
                    ],
                ],
            ],
        ],
    ];
    @endphp
    <script type="application/ld+json">@json($jsonLd)</script>

    <style>
        /* ── RESET ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; font-size: 16px; }

        /* ── TOKENS ── */
        :root {
            --black:      #0a0a0a;
            --near-black: #111111;
            --dark:       #1a1a1a;
            --mid:        #2a2a2a;
            --border:     #e0e0e0;
            --border-dark:#333333;
            --text:       #0a0a0a;
            --text-muted: #555555;
            --text-light: #888888;
            --white:      #ffffff;
            --off-white:  #f9f9f9;
            --code-bg:    #f4f4f4;
            --code-bg-dark: #111111;
            --accent:     #0a0a0a;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--white);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ── TYPOGRAPHY UTILS ── */
        .font-display { font-family: 'Space Grotesk', sans-serif; }
        .font-mono    { font-family: 'JetBrains Mono', monospace; }

        /* ── NAV ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 200;
            background: rgba(255,255,255,0.97);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; height: 60px;
        }
        .nav-logo {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700; font-size: 1rem;
            color: var(--black); text-decoration: none;
            display: flex; align-items: center; gap: 0.5rem;
            flex-shrink: 0;
        }
        .nav-logo .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--black); display: inline-block;
        }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a {
            color: var(--text-muted); text-decoration: none;
            font-size: 0.88rem; font-weight: 500; transition: color 0.15s;
        }
        .nav-links a:hover { color: var(--black); }
        .nav-badge {
            background: var(--black); color: var(--white);
            font-family: 'Space Grotesk', sans-serif; font-weight: 600;
            font-size: 0.75rem; padding: 0.35rem 0.85rem;
            border-radius: 100px; text-decoration: none;
            flex-shrink: 0; transition: opacity 0.15s;
        }
        .nav-badge:hover { opacity: 0.8; }
        .hamburger {
            display: none; flex-direction: column; gap: 5px;
            cursor: pointer; background: none; border: none; padding: 4px;
        }
        .hamburger span {
            display: block; width: 22px; height: 2px;
            background: var(--black); border-radius: 2px; transition: all 0.2s;
        }
        .mobile-menu {
            display: none; position: fixed;
            top: 60px; left: 0; right: 0;
            background: var(--white); border-bottom: 1px solid var(--border);
            padding: 1.5rem 2rem; z-index: 199;
            flex-direction: column; gap: 1.25rem;
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu a {
            color: var(--text); text-decoration: none;
            font-size: 1rem; font-weight: 500;
            padding: 0.25rem 0;
            border-bottom: 1px solid var(--border);
        }
        .mobile-menu a:last-child { border-bottom: none; }
        .mobile-menu .m-badge {
            display: inline-block; background: var(--black); color: var(--white);
            font-family: 'Space Grotesk', sans-serif; font-weight: 600;
            font-size: 0.82rem; padding: 0.5rem 1rem; border-radius: 6px;
            text-decoration: none; margin-top: 0.25rem; align-self: flex-start;
        }

        /* ── HERO ── */
        .hero {
            padding: 7rem 2rem 5rem;
            border-bottom: 1px solid var(--border);
        }
        .hero-grid {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center;
        }
        .hero-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem; color: var(--text-muted);
            letter-spacing: 0.12em; text-transform: uppercase;
            margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 0.75rem;
        }
        .hero-eyebrow::before {
            content: ''; display: block;
            width: 2rem; height: 1px; background: var(--text-muted);
        }
        .hero-headline {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.5rem);
            font-weight: 700; line-height: 1.1;
            margin-bottom: 1.5rem; color: var(--black);
        }
        .hero-subline {
            font-size: 1.05rem; color: var(--text-muted);
            margin-bottom: 2.5rem; line-height: 1.75; max-width: 460px;
        }
        .hero-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .btn-primary {
            background: var(--black); color: var(--white);
            font-family: 'Space Grotesk', sans-serif; font-weight: 600;
            padding: 0.75rem 1.5rem; border-radius: 7px;
            text-decoration: none; font-size: 0.9rem;
            display: inline-flex; align-items: center; gap: 0.4rem;
            transition: opacity 0.15s;
        }
        .btn-primary:hover { opacity: 0.8; }
        .btn-ghost {
            border: 1px solid var(--border); color: var(--text);
            padding: 0.75rem 1.5rem; border-radius: 7px;
            text-decoration: none; font-size: 0.9rem;
            display: inline-flex; align-items: center; gap: 0.4rem;
            transition: border-color 0.15s, background 0.15s;
        }
        .btn-ghost:hover { border-color: var(--black); background: var(--off-white); }

        /* ── TERMINAL ── */
        .hero-terminal {
            background: var(--near-black);
            border: 1px solid var(--border-dark);
            border-radius: 10px; overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .terminal-bar {
            background: #1e1e1e; padding: 0.7rem 1rem;
            display: flex; align-items: center; gap: 0.4rem;
            border-bottom: 1px solid #333;
        }
        .terminal-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .terminal-bar .url-bar {
            flex: 1; margin-left: 0.5rem;
            background: #2a2a2a; border-radius: 4px;
            padding: 0.25rem 0.6rem;
            font-family: 'JetBrains Mono', monospace; font-size: 0.68rem;
            color: #888; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .terminal-body { padding: 1.25rem; min-height: 260px; }
        .terminal-tabs { display: flex; gap: 0.25rem; margin-bottom: 1rem; }
        .t-tab {
            font-family: 'JetBrains Mono', monospace; font-size: 0.68rem;
            padding: 0.3rem 0.65rem; border-radius: 4px;
            border: 1px solid #333; background: transparent;
            color: #666; cursor: pointer; transition: all 0.15s;
        }
        .t-tab.active { background: #2a2a2a; color: #e2e2e2; border-color: #555; }
        .code-output {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; line-height: 1.75; color: #ccc;
        }
        .code-output .k { color: #7dd3fc; }
        .code-output .s { color: #a3e635; }
        .code-output .n { color: #f9a8d4; }
        .code-output .c { color: #555; }
        .code-output .p { color: #e2e2e2; }

        /* ── STATS ── */
        .stats-bar {
            background: var(--off-white);
            border-bottom: 1px solid var(--border);
            padding: 1.75rem 2rem;
        }
        .stats-inner {
            max-width: 1100px; margin: 0 auto;
            display: flex; justify-content: space-between;
            gap: 1rem; flex-wrap: wrap;
        }
        .stat { text-align: center; flex: 1; min-width: 100px; }
        .stat-number {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2rem; font-weight: 700; color: var(--black);
            display: block; line-height: 1.2;
        }
        .stat-label { font-size: 0.78rem; color: var(--text-muted); margin-top: 0.15rem; }

        /* ── SECTIONS ── */
        section { padding: 5rem 2rem; }
        .section-inner { max-width: 1100px; margin: 0 auto; }
        .alt-bg { background: var(--off-white); }
        .section-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; color: var(--text-muted);
            letter-spacing: 0.12em; text-transform: uppercase;
            margin-bottom: 0.6rem;
        }
        .section-heading {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 700; color: var(--black);
            margin-bottom: 0.85rem; line-height: 1.2;
        }
        .section-sub {
            font-size: 1rem; color: var(--text-muted);
            max-width: 580px; margin-bottom: 2.5rem; line-height: 1.7;
        }
        .divider { border: none; border-top: 1px solid var(--border); }

        /* ── PROBLEM CARDS ── */
        .problem-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px;
            border: 1px solid var(--border); background: var(--border);
        }
        .problem-card {
            background: var(--white); padding: 2rem 1.75rem;
            position: relative;
        }
        .problem-card::before {
            content: attr(data-num);
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem; color: var(--text-light);
            display: block; margin-bottom: 1rem;
            letter-spacing: 0.05em;
        }
        .card-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600; font-size: 1rem;
            margin-bottom: 0.6rem; color: var(--black);
        }
        .card-text { font-size: 0.88rem; color: var(--text-muted); line-height: 1.65; }

        /* ── ENDPOINT DOCS ── */
        .base-url-banner {
            background: var(--near-black); border-radius: 8px;
            padding: 1rem 1.25rem; margin-bottom: 2rem;
            display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
        }
        .base-url-label { font-size: 0.75rem; color: #666; white-space: nowrap; }
        .base-url-value {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem; color: #a3e635; flex: 1;
            word-break: break-all;
        }
        .copy-inline-btn {
            background: #2a2a2a; border: 1px solid #444; color: #aaa;
            font-size: 0.7rem; padding: 0.25rem 0.6rem; border-radius: 4px;
            cursor: pointer; transition: all 0.15s; white-space: nowrap;
            font-family: 'Space Grotesk', sans-serif;
        }
        .copy-inline-btn:hover { color: #fff; border-color: #666; }

        .endpoint-grid { display: flex; flex-direction: column; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
        .endpoint-card { border-bottom: 1px solid var(--border); }
        .endpoint-card:last-child { border-bottom: none; }
        .endpoint-header {
            display: flex; align-items: center; gap: 0.85rem;
            padding: 1rem 1.25rem; background: var(--white);
            cursor: pointer; border: none; width: 100%; text-align: left;
            transition: background 0.1s;
        }
        .endpoint-header:hover { background: var(--off-white); }
        .method-badge {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem; font-weight: 500;
            padding: 0.2rem 0.5rem; border-radius: 3px;
            background: var(--black); color: var(--white);
            flex-shrink: 0; letter-spacing: 0.05em;
        }
        .endpoint-path {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem; color: var(--black); flex: 1;
        }
        .endpoint-desc { font-size: 0.8rem; color: var(--text-muted); }
        .endpoint-chevron { color: var(--text-light); transition: transform 0.2s; flex-shrink: 0; font-size: 0.85rem; }
        .endpoint-card.open .endpoint-chevron { transform: rotate(180deg); }
        .endpoint-body { display: none; padding: 1.25rem 1.25rem 1.5rem; border-top: 1px solid var(--border); background: var(--off-white); }
        .endpoint-body.open { display: block; }

        .param-table { width: 100%; border-collapse: collapse; margin: 0.75rem 0 1rem; font-size: 0.82rem; }
        .param-table th {
            text-align: left; padding: 0.5rem 0.75rem;
            color: var(--text-muted); border-bottom: 1px solid var(--border);
            font-weight: 500; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em;
        }
        .param-table td { padding: 0.5rem 0.75rem; border-bottom: 1px solid var(--border); vertical-align: top; }
        .param-table tr:last-child td { border-bottom: none; }
        .param-name { font-family: 'JetBrains Mono', monospace; font-size: 0.8rem; color: var(--black); }
        .param-type { font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; color: var(--text-muted); }
        .param-required { font-size: 0.68rem; padding: 0.15rem 0.4rem; border-radius: 3px; background: var(--black); color: var(--white); }
        .param-optional { font-size: 0.68rem; padding: 0.15rem 0.4rem; border-radius: 3px; background: #e8e8e8; color: var(--text-muted); }

        .example-label {
            font-size: 0.7rem; color: var(--text-light);
            letter-spacing: 0.08em; text-transform: uppercase;
            margin: 1rem 0 0.5rem;
        }
        .code-block {
            background: var(--near-black); border-radius: 6px;
            padding: 1rem 1.1rem; overflow-x: auto;
            font-family: 'JetBrains Mono', monospace; font-size: 0.74rem;
            line-height: 1.7; color: #ccc; position: relative;
        }
        .code-block code { color: #a3e635; }
        .copy-btn {
            position: absolute; top: 0.6rem; right: 0.6rem;
            background: #2a2a2a; border: 1px solid #444; color: #888;
            font-size: 0.68rem; padding: 0.2rem 0.5rem; border-radius: 3px;
            cursor: pointer; font-family: 'Space Grotesk', sans-serif;
            transition: all 0.15s;
        }
        .copy-btn:hover { color: #fff; border-color: #666; }

        /* ── ANATOMY ── */
        .anatomy-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .anatomy-note {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 7px; padding: 1.25rem; margin-top: 0.75rem;
        }
        .anatomy-note:first-child { margin-top: 0; }
        .anatomy-note-title { font-family: 'Space Grotesk', sans-serif; font-weight: 600; font-size: 0.85rem; margin-bottom: 0.4rem; }
        .anatomy-note-text { font-size: 0.83rem; color: var(--text-muted); line-height: 1.6; }

        /* ── INTEGRATION ── */
        .integration-tabs { display: flex; gap: 0.4rem; margin-bottom: 1.25rem; flex-wrap: wrap; }
        .int-tab {
            font-family: 'Space Grotesk', sans-serif; font-size: 0.82rem; font-weight: 500;
            padding: 0.45rem 1rem; border-radius: 6px;
            border: 1px solid var(--border); background: var(--white);
            color: var(--text-muted); cursor: pointer; transition: all 0.15s;
        }
        .int-tab:hover { border-color: var(--black); color: var(--black); }
        .int-tab.active { background: var(--black); color: var(--white); border-color: var(--black); }
        .int-panel { display: none; }
        .int-panel.active { display: block; }

        /* ── USE CASES ── */
        .usecase-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 1px; border: 1px solid var(--border); background: var(--border);
        }
        .usecase-card {
            background: var(--white); padding: 1.5rem;
        }
        .usecase-icon {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem; color: var(--text-light);
            letter-spacing: 0.1em; margin-bottom: 0.8rem;
        }
        .usecase-title { font-family: 'Space Grotesk', sans-serif; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .usecase-text { font-size: 0.82rem; color: var(--text-muted); line-height: 1.6; }

        /* ── FAQ ── */
        .faq-list { max-width: 720px; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; }
        .faq-item { border-bottom: 1px solid var(--border); }
        .faq-item:last-child { border-bottom: none; }
        .faq-q {
            width: 100%; text-align: left; padding: 1.1rem 1.25rem;
            background: var(--white); font-family: 'Space Grotesk', sans-serif;
            font-weight: 500; font-size: 0.93rem; color: var(--black);
            cursor: pointer; border: none;
            display: flex; justify-content: space-between; align-items: center; gap: 1rem;
            transition: background 0.1s;
        }
        .faq-q:hover { background: var(--off-white); }
        .faq-icon { color: var(--text-light); transition: transform 0.2s; flex-shrink: 0; font-size: 1.1rem; }
        .faq-item.open .faq-icon { transform: rotate(45deg); }
        .faq-a {
            display: none; padding: 0 1.25rem 1.25rem;
            font-size: 0.88rem; color: var(--text-muted); line-height: 1.7;
            background: var(--off-white); border-top: 1px solid var(--border);
        }
        .faq-a code { font-family: 'JetBrains Mono', monospace; font-size: 0.82rem; background: #e8e8e8; padding: 0.1rem 0.3rem; border-radius: 3px; }
        .faq-item.open .faq-a { display: block; }

        /* ── FOOTER ── */
        footer {
            background: var(--near-black); color: #aaa;
            padding: 3rem 2rem; border-top: 1px solid var(--border);
        }
        .footer-inner {
            max-width: 1100px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: flex-start;
            flex-wrap: wrap; gap: 2rem;
        }
        .footer-brand { font-family: 'Space Grotesk', sans-serif; font-weight: 700; color: var(--white); font-size: 1rem; }
        .footer-text { font-size: 0.82rem; margin-top: 0.3rem; line-height: 1.6; }
        .footer-text a { color: #888; transition: color 0.15s; }
        .footer-text a:hover { color: var(--white); }
        .footer-links { display: flex; gap: 1.5rem; flex-wrap: wrap; }
        .footer-links a { font-size: 0.82rem; color: #666; text-decoration: none; transition: color 0.15s; }
        .footer-links a:hover { color: var(--white); }
        .footer-divider { height: 1px; background: #2a2a2a; margin: 2rem 0; }
        .footer-bottom { max-width: 1100px; margin: 0 auto; font-size: 0.75rem; color: #444; }

        /* ── SCOPE SECTION ── */
        .scope-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .scope-col h3 { font-family: 'Space Grotesk', sans-serif; font-weight: 600; font-size: 1rem; margin-bottom: 1rem; }
        .scope-item {
            display: flex; gap: 0.75rem; margin-bottom: 1rem;
            padding-bottom: 1rem; border-bottom: 1px solid var(--border);
        }
        .scope-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .scope-icon { font-size: 1rem; flex-shrink: 0; margin-top: 0.1rem; }
        .scope-item-title { font-weight: 600; font-size: 0.88rem; margin-bottom: 0.2rem; }
        .scope-item-text { font-size: 0.82rem; color: var(--text-muted); line-height: 1.6; }

        /* DECISION TABLE */
        .decision-table { width: 100%; border-collapse: collapse; font-size: 0.83rem; margin-top: 1.5rem; }
        .decision-table th { text-align: left; padding: 0.6rem 0.85rem; background: var(--off-white); border: 1px solid var(--border); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .decision-table td { padding: 0.6rem 0.85rem; border: 1px solid var(--border); vertical-align: top; line-height: 1.5; }
        .decision-table tr:hover td { background: var(--off-white); }
        .tag-free { font-size: 0.7rem; padding: 0.1rem 0.4rem; border-radius: 3px; background: var(--black); color: var(--white); white-space: nowrap; }
        .tag-paid { font-size: 0.7rem; padding: 0.1rem 0.4rem; border-radius: 3px; background: #e8e8e8; color: var(--text-muted); white-space: nowrap; }
        .tag-no   { font-size: 0.7rem; padding: 0.1rem 0.4rem; border-radius: 3px; background: #fee; color: #c00; white-space: nowrap; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .problem-grid { grid-template-columns: repeat(2, 1fr); }
            .usecase-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 860px) {
            .hero-grid { grid-template-columns: 1fr; gap: 3rem; }
            .hero-terminal { display: none; }
            .anatomy-grid { grid-template-columns: 1fr; }
            .scope-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 680px) {
            nav { padding: 0 1.25rem; }
            .nav-links, .nav-badge { display: none; }
            .hamburger { display: flex; }
            section { padding: 3.5rem 1.25rem; }
            .hero { padding: 5.5rem 1.25rem 3.5rem; }
            .stats-inner { justify-content: center; }
            .stat { min-width: 80px; }
            .problem-grid { grid-template-columns: 1fr; }
            .usecase-grid { grid-template-columns: 1fr; }
            .endpoint-desc { display: none; }
            .base-url-banner { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
            .footer-inner { flex-direction: column; }
            .decision-table { font-size: 0.75rem; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
    </style>
</head>
<body>

@include('components.nav')

@include('components.hero')

@include('components.stats')

@php
    $statesFile = base_path('packages/nigeria-locations/src/data/states.json');
    $lgasFile = base_path('packages/nigeria-locations/src/data/lgas.json');
    $lgaCounts = file_exists($lgasFile)
        ? collect(json_decode(file_get_contents($lgasFile), true))->countBy('state')
        : collect();
    $browseStates = file_exists($statesFile)
        ? collect(json_decode(file_get_contents($statesFile), true))
            ->map(fn ($s) => array_merge($s, ['lga_count' => $lgaCounts[$s['name']] ?? 0]))
        : collect();
@endphp
<section class="alt-bg" id="browse-data">
    <div class="section-inner">
        <p class="section-eyebrow">Browse the data</p>
        <h2 class="section-heading">Every Nigerian state, LGA and postal code — browsable and downloadable</h2>
        <p class="section-sub">Explore state-by-state LGA tables with coordinates and NIPOST postal codes, or download the complete dataset as JSON, CSV or NDJSON. Built for developers, data analysts, search engines, and AI agents.</p>
        <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.5rem">
            <a href="/states" style="background:var(--black);color:var(--white);border-radius:100px;padding:.35rem .9rem;font-size:.82rem;text-decoration:none">All 37 states →</a>
            <a href="/datasets" style="border:1px solid var(--border);border-radius:100px;padding:.35rem .9rem;font-size:.82rem;text-decoration:none">Bulk datasets</a>
            <a href="/openapi.json" style="border:1px solid var(--border);border-radius:100px;padding:.35rem .9rem;font-size:.82rem;text-decoration:none">OpenAPI 3.0</a>
            <a href="/llms.txt" style="border:1px solid var(--border);border-radius:100px;padding:.35rem .9rem;font-size:.82rem;text-decoration:none">llms.txt</a>
            <a href="/mcp.json" style="border:1px solid var(--border);border-radius:100px;padding:.35rem .9rem;font-size:.82rem;text-decoration:none">MCP for AI agents</a>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:.45rem">
            @foreach ($browseStates as $s)
                <a href="/states/{{ $s['slug'] }}" style="border:1px solid var(--border);background:var(--white);border-radius:6px;padding:.3rem .7rem;font-size:.8rem;text-decoration:none;color:var(--text-muted)">{{ $s['name'] }} <span style="color:var(--text-light)">({{ $s['lga_count'] }})</span></a>
            @endforeach
        </div>
    </div>
</section>

<hr class="divider">

@include('components.problem')

<hr class="divider">

@include('components.endpoints')

<hr class="divider">

@include('components.npm')

<hr class="divider">

@include('components.integration')

<hr class="divider">

@include('components.useCases')

<hr class="divider">

@include('components.scope')

<hr class="divider">

@include('components.faq')

@include('components.footer')

<script>
    // ── MOBILE NAV ──
    const hamburger  = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    hamburger.addEventListener('click', () => mobileMenu.classList.toggle('open'));
    mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mobileMenu.classList.remove('open')));

    // ── HERO TERMINAL TABS ──
    function switchTab(btn, id) {
        document.querySelectorAll('.t-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        ['resp','nearby','postal'].forEach(k => {
            document.getElementById('tab-' + k).style.display = k === id ? 'block' : 'none';
        });
    }

    // ── ENDPOINT ACCORDION ──
    function toggleEndpoint(id) {
        const card   = document.getElementById(id);
        const body   = card.querySelector('.endpoint-body');
        const isOpen = card.classList.contains('open');
        document.querySelectorAll('.endpoint-card').forEach(c => {
            c.classList.remove('open');
            c.querySelector('.endpoint-body').classList.remove('open');
        });
        if (!isOpen) { card.classList.add('open'); body.classList.add('open'); }
    }

    // ── INTEGRATION TABS ──
    function switchIntTab(btn, id) {
        document.querySelectorAll('.int-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.int-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('int-' + id).classList.add('active');
    }

    // ── FAQ ACCORDION ──
    function toggleFaq(btn) { btn.closest('.faq-item').classList.toggle('open'); }

    // ── COPY HELPERS ──
    function copyText(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = orig; }, 2000);
        });
    }
    function copyBlock(btn) {
        const block = btn.closest('.code-block');
        const text  = block.innerText.replace(/^Copy\n?/, '').trim();
        copyText(text, btn);
    }

    // Open first endpoint on load
    toggleEndpoint('ep1');
</script>
</body>
</html>
