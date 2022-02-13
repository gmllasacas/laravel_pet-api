<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class LocationCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'data' => array_map(function ($location) {
                return [
                    'id' => $location->id,
                    'name' => $location->name,
                    'primary_address' => $location->primary_address,
                    'secondary_address' => $location->secondary_address,
                    'city' => $location->city,
                    'state_code' => $location->state_code,
                    'zip_code' => $location->zip_code,
                    'phone_number' => $location->phone_number,
                    'image' => $location->image,
                    'active' => $location->active,
                ];
            }, $this->all())
        ];
    }
}
