<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PetSexCollection extends ResourceCollection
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
            'data' => array_map(function ($sex) {
                return [
                    'id' => $sex->id,
                    'name' => $sex->name,
                    'abbreviation' => $sex->abbreviation,
                    'is_desexed' => $sex->is_desexed,
                ];
            }, $this->all())
        ];
    }
}
