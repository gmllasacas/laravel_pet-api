<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class VisitCollection extends ResourceCollection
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
            'data' => array_map(function ($appointment) {

                if ($appointment->consult) {
                    $date = new \DateTime();
                    $date->setTimezone(new \DateTimeZone($appointment->location->timezone));
                    $date->setTimestamp($appointment->start_at);

                    $date_formated = $date->format('Y-m-d H:i:s');

                    $pet_problems = [];

                    foreach ($appointment->consult->getPetProblems() as $problem) {
                        $pet_problems[] = [
                            'id' => $problem->id,
                            'name' => $problem->name
                        ];
                    }

                    return [
                        'consult' => [
                            'id' => $appointment->consult->id,
                            'description' => $appointment->consult->description,
                            'date' => $appointment->consult->date,
                            'pet_problems' => $pet_problems,
                            'vet' => [
                                'id' => $appointment->consult->veterinarian->id ?? '',
                                'description' => $appointment->consult->veterinarian->name ?? '',
                            ],
                        ],
                        'pet' => [
                            'id' => $appointment->pet->id,
                            'name' => $appointment->pet->name,
                        ],
                        'appointment' => [
                            'id' => $appointment->id,
                            'start_at' => $date_formated,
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
                        ]
                    ];
                }

                return [];

            }, $this->all())
        ];
    }
}
