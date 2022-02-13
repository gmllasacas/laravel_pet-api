<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class MembershipPlanCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data' => array_map(function ($plan) {
                return [
                    'id'                            => $plan->id,
                    'name'                          => $plan->name,
                    'description'                   => $plan->description,
                    'annual_price'                  => $plan->annual_price,
                    'fear_free_experience'          => $plan->fear_free_experience,
                    'free_app_access'               => $plan->free_app_access,
                    'free_comfort_visits'           => $plan->free_comfort_visits,
                    'free_telehealth'               => $plan->free_telehealth,
                    'free_in_person_exam'           => $plan->free_in_person_exam,
                    'appointment_turnaround'        => $plan->appointment_turnaround,
                    'core_vaccines'                 => $plan->core_vaccines,
                    'new_member_kit'                => $plan->new_member_kit
                ];
            }, $this->all())
        ];
    }
}
