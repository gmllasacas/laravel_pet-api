<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class AppointmentCollection extends ResourceCollection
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
            'data' => array_map(function ($appointment) {

                $date = new \DateTime();
                $date->setTimezone(new \DateTimeZone($appointment->location->timezone));
                $date->setTimestamp($appointment->start_at);
                $date_formated = $date->format('Y-m-d H:i:s');

                return [
                    'id' => $appointment->id,
                    'pet' => [
                        'id' => $appointment->pet->id,
                        'name' => $appointment->pet->name,
                    ],
                    'type' => [
                        'id' => $appointment->type->id ?? '',
                        'name' => $appointment->type->name ?? '',
                    ],
                    'status' => [
                        'id' => $appointment->status->id,
                        'name' => $appointment->status->name,
                    ],
                    'vet' => [
                        'id' => $appointment->veterinarian ? $appointment->veterinarian->id : null,
                        'name' => $appointment->veterinarian ? $appointment->veterinarian->name : null,
                    ],
                    'start_at' => $appointment->start_at,
                    'timezone' => $appointment->location->timezone,
                    'start_at_date' => $date_formated,
                    'duration' => $appointment->duration / 60,
                    'description' => $appointment->description,
                    'destination_address' => $appointment->destination_address,
                    'cancel' => $appointment->cancel,
                    'cancellation_reason' => $appointment->cancellation_reason,
                    'cancellation_reason_text' => $appointment->cancellation_reason_text,
                ];

            }, $this->all())
        ];
    }
}
