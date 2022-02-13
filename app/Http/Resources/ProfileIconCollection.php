<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ProfileIconCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     *
     * @throws \Exception
     */
    public function toArray($request)
    {
        return [
            'data' => array_map(function ($profileicon) {
                return [
                    'id' => $profileicon->id,
                    'tag' => $profileicon->tag,
                    'image' => $profileicon->image,
                ];
            }, $this->all())
        ];
    }
}
