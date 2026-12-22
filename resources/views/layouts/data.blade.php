<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <link rel="canonical" href="@yield('canonical')">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nigeria Locations API">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:url" content="@yield('canonical')">
    <meta name="twitter:card" content="summary">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="alternate" type="application/json" title="OpenAPI 3.0 specification" href="/openapi.json">
    <link rel="alternate" type="text/plain" title="LLM documentation" href="/llms.txt">
    @yield('head')
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --black:#0a0a0a; --muted:#555; --light:#888; --border:#e0e0e0; --off:#f9f9f9; --code:#111; }
        body { font-family:'Inter', system-ui, sans-serif; color:var(--black); background:#fff; line-height:1.65; }
        a { color:inherit; }
        .display, h1, h2, h3 { font-family:'Space Grotesk', sans-serif; line-height:1.2; }
        .mono { font-family:'JetBrains Mono', monospace; }
        nav.top { position:sticky; top:0; z-index:10; background:rgba(255,255,255,.97); border-bottom:1px solid var(--border); padding:0 2rem; height:60px; display:flex; align-items:center; justify-content:space-between; gap:1rem; }
        .wrap { max-width:1100px; margin:0 auto; padding:0 2rem; }
        .logo { font-family:'Space Grotesk',sans-serif; font-weight:700; text-decoration:none; display:flex; align-items:center; gap:.5rem; }
        .logo .dot { width:8px; height:8px; border-radius:50%; background:var(--black); }
        .nav-links { display:flex; gap:1.5rem; list-style:none; align-items:center; }
        .nav-links a { font-size:.88rem; color:var(--muted); text-decoration:none; font-weight:500; }
        .nav-links a:hover, .nav-links a.active { color:var(--black); }
        .crumbs { font-size:.8rem; color:var(--light); padding:1.25rem 0 0; }
        .crumbs a { text-decoration:none; color:var(--muted); }
        .crumbs a:hover { text-decoration:underline; }
        header.page { padding:2rem 0 2.5rem; border-bottom:1px solid var(--border); }
        .eyebrow { font-family:'JetBrains Mono',monospace; font-size:.72rem; letter-spacing:.12em; text-transform:uppercase; color:var(--muted); margin-bottom:.75rem; }
        h1 { font-size:clamp(1.9rem,3.5vw,2.75rem); font-weight:700; margin-bottom:1rem; }
        .lead { font-size:1.02rem; color:var(--muted); max-width:720px; }
        section { padding:3rem 0; border-bottom:1px solid var(--border); }
        h2 { font-size:1.45rem; margin-bottom:.75rem; }
        h3 { font-size:1.05rem; margin-bottom:.5rem; }
        p { margin-bottom:1rem; }
        .meta-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(155px,1fr)); gap:1px; background:var(--border); border:1px solid var(--border); border-radius:8px; overflow:hidden; margin:2rem 0 0; }
        .meta-cell { background:#fff; padding:1rem 1.1rem; }
        .meta-cell .k { display:block; font-size:.72rem; color:var(--light); text-transform:uppercase; letter-spacing:.06em; }
        .meta-cell .v { font-family:'Space Grotesk',sans-serif; font-weight:600; font-size:1.05rem; }
        .table-wrap { overflow-x:auto; border:1px solid var(--border); border-radius:8px; }
        table { width:100%; border-collapse:collapse; font-size:.88rem; }
        th, td { text-align:left; padding:.7rem .9rem; border-bottom:1px solid var(--border); white-space:nowrap; }
        th { background:var(--off); font-weight:600; font-size:.78rem; color:var(--muted); }
        tr:last-child td { border-bottom:none; }
        tbody tr:hover { background:#fafafa; }
        a.link { text-decoration:none; border-bottom:1px solid #bbb; }
        a.link:hover { border-color:var(--black); }
        .btn { display:inline-block; background:var(--black); color:#fff; text-decoration:none; padding:.6rem 1.1rem; border-radius:6px; font-size:.86rem; font-weight:600; font-family:'Space Grotesk',sans-serif; }
        .btn-ghost { display:inline-block; border:1px solid var(--border); color:var(--black); text-decoration:none; padding:.6rem 1.1rem; border-radius:6px; font-size:.86rem; font-weight:500; }
        .btn-ghost:hover { border-color:var(--black); }
        .actions { display:flex; flex-wrap:wrap; gap:.6rem; margin-top:1.25rem; }
        pre { background:var(--code); color:#e5e5e5; padding:1.1rem 1.25rem; border-radius:8px; overflow-x:auto; font-size:.8rem; line-height:1.7; margin-top:1rem; }
        .pill-row { display:flex; flex-wrap:wrap; gap:.5rem; }
        .pill { border:1px solid var(--border); border-radius:100px; padding:.25rem .75rem; font-size:.8rem; text-decoration:none; color:var(--muted); }
        .pill:hover { border-color:var(--black); color:var(--black); }
        .faq { display:grid; gap:1.25rem; max-width:760px; }
        .faq h3 { font-size:.98rem; }
        .faq p { color:var(--muted); font-size:.92rem; margin:0; }
        footer { padding:2.5rem 0 3rem; color:var(--muted); font-size:.85rem; }
        footer .foot-links { display:flex; flex-wrap:wrap; gap:1.25rem; margin-bottom:1rem; }
        footer a { text-decoration:none; color:var(--muted); }
        footer a:hover { color:var(--black); text-decoration:underline; }
        @media (max-width:640px) { nav.top { padding:0 1rem; } .nav-links { gap:.85rem; } .wrap { padding:0 1rem; } }
    </style>
</head>
<body>
<nav class="top">
    <a class="logo" href="/"><span class="dot"></span> NigeriaLocations</a>
    <ul class="nav-links">
        <li><a href="/states" class="{{ request()->is('states*') ? 'active' : '' }}">States &amp; LGAs</a></li>
        <li><a href="/datasets" class="{{ request()->is('datasets*') ? 'active' : '' }}">Datasets</a></li>
        <li><a href="/api/v1/meta">API Meta</a></li>
        <li><a href="/llms.txt">llms.txt</a></li>
        <li><a href="/#endpoints">API Docs</a></li>
    </ul>
</nav>
<div class="wrap">
    @yield('body')
    <footer>
        <div class="foot-links">
            <a href="/">Home</a>
            <a href="/states">All 37 States &amp; FCT</a>
            <a href="/datasets">Bulk Datasets</a>
            <a href="/openapi.json">OpenAPI Spec</a>
            <a href="/llms.txt">llms.txt</a>
            <a href="/mcp.json">MCP Manifest</a>
            <a href="https://jdd-webmaster.github.io/geo-location/">Full Docs</a>
            <a href="https://www.npmjs.com/package/@uselodger/nigeria-locations">npm SDK</a>
            <a href="https://github.com/JDD-Webmaster/geo-location">Source</a>
        </div>
        <div>Free &amp; open. Code MIT; bundled geographic data primarily ODbL v1.0 with attribution to the <a href="https://github.com/dr5hn/countries-states-cities-database">Countries States Cities Database</a>. Built by Jamiu Adewale Yusuf.</div>
    </footer>
</div>
@yield('scripts')
</body>
</html>
