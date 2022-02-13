<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PetTraitsCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = [];

        foreach ($this->all() as $trait) {

            if (!isset($data[$trait->type])) {
                $data[$trait->type] = [];
            }

            $data[$trait->type][] = [
                'id'    => $trait->id,
                'name'  => $trait->name
            ];
        }

        return [
            'data' => $data
        ];
    }
}
