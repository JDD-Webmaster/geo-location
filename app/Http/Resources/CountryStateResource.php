<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryStateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->source_id,
            'name'         => $this->name,
            'state_code'   => $this->state_code,
            'type'         => $this->type,
            'country'      => $this->country_name,
            'country_code' => $this->country_code,
            'coordinates'  => [
                'lat' => $this->latitude,
                'lng' => $this->longitude,
            ],
        ];
    }
}
