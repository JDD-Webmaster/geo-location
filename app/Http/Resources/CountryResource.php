<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->source_id,
            'name'          => $this->name,
            'iso2'          => $this->iso2,
            'iso3'          => $this->iso3,
            'numeric_code'  => $this->numeric_code,
            'phone_code'    => $this->phone_code,
            'capital'       => $this->capital,
            'currency'      => $this->currency,
            'currency_name' => $this->currency_name,
            'currency_symbol' => $this->currency_symbol,
            'tld'           => $this->tld,
            'native'        => $this->native,
            'region'        => $this->region,
            'subregion'     => $this->subregion,
            'nationality'   => $this->nationality,
            'timezones'     => $this->timezones ?? [],
            'translations'  => $this->translations ?? [],
            'coordinates'   => [
                'lat' => $this->latitude,
                'lng' => $this->longitude,
            ],
            'emoji'         => $this->emoji,
            'emojiU'        => $this->emoji_u,
            'state_count'   => $this->when(isset($this->country_states_count), fn() => $this->country_states_count),
        ];
    }
}
