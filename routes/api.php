<?php

use App\Http\Controllers\CountryController;
use App\Http\Controllers\GeoController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\RegionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Discovery & unified search
    Route::get('/meta', MetaController::class);
    Route::get('/search', [RegionController::class, 'search']);

    // Global countries and their states/provinces
    Route::get('/countries', [CountryController::class, 'countries']);
    Route::get('/countries/{code}/states/{state}', [CountryController::class, 'state']);
    Route::get('/countries/{code}/states', [CountryController::class, 'states']);
    Route::get('/countries/{code}', [CountryController::class, 'country']);

    // Nigeria states (with LGAs, bounds, geo zones)
    Route::get('/states', [RegionController::class, 'states']);
    Route::get('/states/{slug}/lgas', [RegionController::class, 'lgasByState']);
    Route::get('/states/{slug}', [RegionController::class, 'stateDetail']);

    // LGAs
    Route::get('/lgas/search', [RegionController::class, 'searchLgas']);
    Route::get('/lgas', [RegionController::class, 'lgas']);

    // Geo Zones
    Route::get('/geo-zones/{zone}/states', [RegionController::class, 'statesByGeoZone']);
    Route::get('/geo-zones', [RegionController::class, 'geoZones']);

    // Postal
    Route::get('/postal-codes/lookup', [RegionController::class, 'postalLookup']);

    // Proximity
    Route::get('/nearby', [RegionController::class, 'nearby']);





    // ── GEOCODING ──────────────────────────────────────────────────────────────

    // Reverse geocode: lat/lng → address + LGA + state
    Route::get('/geocode/reverse', [GeoController::class, 'reverse']);

    // Forward geocode / autocomplete: text → Nigerian addresses
    Route::get('/geocode/search', [GeoController::class, 'search']);

    // Batch reverse geocode: up to 20 coords at once (local DB only)
    Route::post('/geocode/batch', [GeoController::class, 'batchReverse']);

    // Validate if coordinates are inside Nigeria
    Route::get('/geocode/validate', [GeoController::class, 'validateCoordinates']);

    // ── ROUTING ────────────────────────────────────────────────────────────────

    // Route between two coordinates (OSRM: polyline + steps + duration)
    Route::get('/route', [GeoController::class, 'route']);

    // Route between two LGAs by slug
    Route::get('/route/lgas', [GeoController::class, 'routeLgas']);

    // ── DISTANCE ───────────────────────────────────────────────────────────────

    // Straight-line Haversine distance (no external API)
    Route::get('/distance', [GeoController::class, 'distance']);

    // Distance matrix: many origins × many destinations
    Route::post('/distance/matrix', [GeoController::class, 'distanceMatrix']);

    // ── BOUNDS & NEARBY ────────────────────────────────────────────────────────

    // State bounding box + center (for map camera fly-to)
    Route::get('/states/{slug}/bounds', [GeoController::class, 'stateBounds']);

    // LGA bounding box + center
    Route::get('/lgas/{slug}/bounds', [GeoController::class, 'lgaBounds']);

    // LGAs near a given LGA
    Route::get('/lgas/{slug}/nearby-lgas', [GeoController::class, 'nearbyLgas']);


});
