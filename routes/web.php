<?php

use App\Http\Controllers\DatasetController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Data-rich HTML landing pages (SEO / answer-engine surfaces)
Route::get('/states', [PageController::class, 'statesIndex'])->name('states.index');
Route::get('/states/{slug}', [PageController::class, 'stateDetail'])->name('states.detail');
Route::get('/datasets', [PageController::class, 'datasets'])->name('datasets');
Route::get('/search', [PageController::class, 'search'])->name('search');

// Machine-readable discovery files (fallback if the web server does not serve static files)
foreach ([
    'llms.txt' => 'text/plain; charset=utf-8',
    'llms-full.txt' => 'text/plain; charset=utf-8',
    'robots.txt' => 'text/plain; charset=utf-8',
    'openapi.json' => 'application/json; charset=utf-8',
    'mcp.json' => 'application/json; charset=utf-8',
    'sitemap.xml' => 'application/xml; charset=utf-8',
] as $file => $contentType) {
    Route::get('/' . $file, fn () => response(
        file_exists(public_path($file)) ? file_get_contents(public_path($file)) : '',
        200,
        ['Content-Type' => $contentType, 'Cache-Control' => 'public, max-age=3600']
    ));
}

// Bulk downloadable datasets
Route::get('/datasets/{dataset}.{format}', DatasetController::class)
    ->whereIn('dataset', ['nigeria', 'states', 'lgas', 'countries', 'country-states'])
    ->whereIn('format', ['json', 'ndjson', 'csv'])
    ->name('datasets.download');
