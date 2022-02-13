<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PetProfileResource extends JsonResource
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
            'id'                                => $this->id,
            'name'                              => $this->name,
            'age'                               => $this->age,
            'weight'                            => $this->weight,
            'microchip_id'                      => $this->microchip_id,
            'birthday'                          => $this->birthday ? date("m/d/Y", strtotime($this->birthday)) : null,
            'experienced_aggression'            => $this->experienced_aggression,
            'insurance'                         => $this->insurance,
            'favorite_toy'                      => $this->favorite_toy,
            'favorite_treat'                    => $this->favorite_treat,
            'photo_url'                         => $this->photo_url,
            'is_secondary_authorized_person'    => boolval($this->is_secondary_authorized_person),
            'secondary_authorized_person_name'  => $this->is_secondary_authorized_person ? $this->secondary_authorized_person_name : '',
            'notes'                             => json_decode($this->notes),
            'specie'                            => [],
            'breed'                             => [],
            'sex'                               => [],
            'parents'                           => [],
            'traits'                            => [],
            'calming_options'                   => [],
            'previous_vet'                      => [
                'name'                          => $this->previous_vet ? $this->previous_vet->name : '',
                'address'                       => $this->previous_vet ? $this->previous_vet->address : '',
                'phone_number'                  => $this->previous_vet ? $this->previous_vet->phone_number : '',
            ],
            'membership_plan'                   => [
                'id'                            => $this->getActiveMembershipPlan()->membership_plan_id,
                'name'                          => $this->getActiveMembershipPlan()->membership_plan->name,
                'init_date'                     => $this->getActiveMembershipPlan()->init_date,
                'exp_date'                      => $this->getActiveMembershipPlan()->exp_date,
            ]
        ];

        if ($this->specie) {
            $result['specie'] = [
                'id' => $this->specie->id,
                'name' => $this->specie->name,
            ];
        }

        $result['breed'] = [
            'id' => $this->breed->id,
            'name' => $this->breed->name,
        ];

        $result['sex'] = [
            'id' => $this->sex->id,
            'name' => $this->sex->name,
            'abbreviation' => $this->sex->abbreviation,
        ];

        foreach ($this->parents as $parent) {
            $parent_data = [
                'id' => $parent->id,
                'first_name' => $parent->first_name,
                'last_name' => $parent->last_name,
                'email' => $parent->email,
            ];

            $result['parents'][] = $parent_data;
        }

        foreach ($this->traits as $trait) {

            if (!isset($result['traits'][$trait->type])) {
                $data[$trait->type] = [];
            }

            $result['traits'][$trait->type][] = [
                'id'    => $trait->id,
                'name'  => $trait->name
            ];
        }

        foreach ($this->calming_options as $option) {
            $result['calming_options'][] = [
                'id' => $option->id,
                'name' => $option->name,
            ];
        }

        return $result;
    }
}
