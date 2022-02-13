<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PetBreedCollection extends ResourceCollection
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
            'data' => array_map(function ($breed) {
                $result = [
                    'id' => $breed->id,
                    'name' => $breed->name,
                ];

                if ($breed->specie) {
                    $result['specie'] = [
                        'id' => $breed->specie->id,
                        'name' => $breed->specie->name,
                    ];
                }

                return $result;

            }, $this->all())
        ];
    }
}
