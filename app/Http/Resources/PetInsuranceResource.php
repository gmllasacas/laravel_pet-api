<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PetInsuranceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'                => $this->id ?? null,
            'pet_id'            => $this->pet_id ?? null,
            'carrier'           => $this->carrier ?? null,
            'insurance_plan'    => $this->insurance_plan ?? null,
            'member_id'         => $this->member_id ?? null
        ];
    }
}
