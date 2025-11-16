<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'license_number' => $this->license_number,
            'phone_number'   => $this->phone_number,
            'vehicles'       => $this->vehicles ? $this->vehicles->map(function($vehicle) {
                return [
                    'id'           => $vehicle->id,
                    'plate_number' => $vehicle->plate_number,
                    'brand'        => $vehicle->brand,
                    'model'        => $vehicle->model,
                    'year'         => $vehicle->year,
                ];
            }) : [],
        ];
    }
}
