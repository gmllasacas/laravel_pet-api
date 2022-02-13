<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VaccinationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $result = [
            'id' => $this->id,
            'active' => $this->active,
            'ezyvet_vaccination_id' => $this->ezyvet_vaccination_id,
            'ezyvet_vet_id' => $this->ezyvet_vet_id,
            'ezyvet_consult_id' => $this->ezyvet_consult_id,
            'product' => $this->product ? $this->product->toArray() : null,
            'pet' => $this->pet ? [
                'id' => $this->pet->id,
                'name' => $this->pet->name
            ] : null,
            'vet' => $this->vet ? [
                'id' => $this->vet->id,
                'name' => $this->vet->name
            ] : null,
            'ezyvet_animal_id' => $this->ezyvet_animal_id,
            'qty' => $this->qty,
            'description' => $this->description,
            'notes' => $this->notes,
            'date_of_administration' => $this->date_of_administration,
            'date_of_next_administration' => $this->date_of_next_administration,
        ];

        return $result;
    }
}
