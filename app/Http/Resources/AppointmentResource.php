<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $date = new \DateTime();
        $date->setTimezone(new \DateTimeZone($this->location->timezone));
        $date->setTimestamp($this->start_at);
        $date_formated = $date->format('Y-m-d H:i:s');

        return [
            'id' => $this->id,
            'pet' => [
                'id'   => $this->pet->id,
                'name' => $this->pet->name,
            ],
            'type' => [
                'id'   => $this->type->id,
                'name' => $this->type->name,
            ],
            'status' => [
                'id'   => $this->status->id,
                'name' => $this->status->name,
            ],
            'vet' => [
                'id'   => $this->veterinarian ? $this->veterinarian->id : null,
                'name' => $this->veterinarian ? $this->veterinarian->name : null,
            ],
            'start_at' => $this->start_at,
            'timezone' => $this->location->timezone,
            'start_at_date' => $date_formated,
            'duration' => $this->duration / 60,
            'description' => $this->description,
            'destination_address' => $this->destination_address,
            'cancel' => $this->cancel,
            'cancellation_reason' => $this->cancellation_reason,
            'cancellation_reason_text' => $this->cancellation_reason_text,
        ];
    }
}
