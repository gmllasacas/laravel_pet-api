<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicationResource extends JsonResource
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
            'qty' => $this->qty,
            'remaining' => $this->remaining,
            'instructions' => $this->instructions,
            'date_start' => $this->date_start,
            'requested' => $this->requested,
            'prescription' => $this->prescription ? $this->prescription->toArray() : null,
            'product' => $this->product ? $this->product->toArray() : null,
            'pet' => $this->prescription->pet ? [
                'id' => $this->prescription->pet->id,
                'name' => $this->prescription->pet->name
            ] : null,
            'vet' => $this->prescription->vet ? [
                'id' => $this->prescription->vet->id,
                'name' => $this->prescription->vet->name
            ] : null,
        ];

        return $result;
    }
}
