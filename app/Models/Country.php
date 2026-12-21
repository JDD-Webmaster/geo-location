<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
        'source_id',
        'name',
        'iso2',
        'iso3',
        'numeric_code',
        'phone_code',
        'capital',
        'currency',
        'currency_name',
        'currency_symbol',
        'tld',
        'native',
        'region',
        'region_id',
        'subregion',
        'subregion_id',
        'nationality',
        'timezones',
        'translations',
        'latitude',
        'longitude',
        'emoji',
        'emoji_u',
    ];

    protected $casts = [
        'timezones' => 'array',
        'translations' => 'array',
        'latitude' => 'float',
        'longitude' => 'float',
        'source_id' => 'integer',
    ];

    public function countryStates(): HasMany
    {
        return $this->hasMany(CountryState::class, 'country_code', 'iso2');
    }
}
