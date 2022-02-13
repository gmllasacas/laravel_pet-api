<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VisitSummaryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $date = new \DateTime();
        $date->setTimezone(new \DateTimeZone($this->appointment->location->timezone));
        $date->setTimestamp($this->appointment->start_at);

        $date_formated = $date->format('Y-m-d H:i:s');

        $pet_problems = [];

        foreach ($this->getPetProblems() as $problem) {
            $pet_problems[] = [
                'id' => $problem->id,
                'name' => $problem->name
            ];
        }

        $prescription = [];

        if ($this->prescription) {
            $prescription['date'] = $this->prescription->date_of_prescription;
            $prescription['items'] = [];

            if ($this->prescription->items) {
                foreach ($this->prescription->items as $item) {
                    $product = [];

                    if ($item->product) {
                        $product = [
                            'id' => $item->product->id,
                            'name' => $item->product->name,
                            'description' => $item->product->description,
                            'warning' => $item->product->warning,
                        ];
                    }

                    $prescription['items'][] = [
                        'quantity' => $item->qty,
                        'instructions' => $item->instructions,
                        'product' => $product
                    ];
                }
            }
        }

        $future_appointments = [];

        if ($this->pet->future_appointments) {
            foreach ($this->pet->future_appointments as $appointment) {
                $appointment_date = new \DateTime();
                $appointment_date->setTimezone(new \DateTimeZone($appointment->location->timezone));
                $appointment_date->setTimestamp($appointment->start_at);

                $future_appointments[] = [
                    'id' => $appointment->id,
                    'start_at' => $appointment_date->format('Y-m-d H:i:s'),
                    'duration' => $appointment->duration / 60,
                    'description' => $appointment->description,

                    'type' => [
                        'id' => $appointment->type->id ?? '',
                        'name' => $appointment->type->name ?? '',
                    ],

                    'status' => [
                        'id' => $appointment->status->id,
                        'name' => $appointment->status->name,
                    ],
                ];
            }
        }

        return [
            'consult' => [
                'id' => $this->id,
                'description' => $this->description,
                'date' => $this->date,
                'pet_problems' => $pet_problems,
                'vet' => [
                    'id' => $this->veterinarian->id ?? '',
                    'name' => $this->veterinarian->name ?? '',
                ],
                'prescription' => $prescription,
            ],
            'pet' => [
                'id' => $this->pet->id,
                'name' => $this->pet->name,
            ],
            'appointment' => [
                'id' => $this->appointment->id,
                'start_at' => $date_formated,
                'duration' => $this->appointment->duration / 60,
                'description' => $this->appointment->description,

                'type' => [
                    'id' => $this->appointment->type->id ?? '',
                    'name' => $this->appointment->type->name ?? '',
                ],

                'status' => [
                    'id' => $this->appointment->status->id,
                    'name' => $this->appointment->status->name,
                ],
            ],
            'future_appointments' => $future_appointments,
        ];

    }
}
