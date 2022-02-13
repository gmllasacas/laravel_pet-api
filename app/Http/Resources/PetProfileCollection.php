<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PetProfileCollection extends ResourceCollection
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
            'data' => array_map(function ($pet) {

                $pet_profile = [
                    'id'                                => $pet->id,
                    'name'                              => $pet->name,
                    'age'                               => $pet->age,
                    'weight'                            => $pet->weight,
                    'microchip_id'                      => $pet->microchip_id,
                    'birthday'                          => $pet->birthday ? date("m/d/Y", strtotime($pet->birthday)) : null,
                    'experienced_aggression'            => $pet->experienced_aggression,
                    'insurance'                         => $pet->insurance,
                    'favorite_toy'                      => $pet->favorite_toy,
                    'favorite_treat'                    => $pet->favorite_treat,
                    'photo_url'                         => $pet->photo_url,
                    'is_secondary_authorized_person'    => boolval($pet->is_secondary_authorized_person),
                    'secondary_authorized_person_name'  => $pet->is_secondary_authorized_person ? $pet->secondary_authorized_person_name : '',
                    'notes'                             => json_decode($pet->notes),
                    'specie'                            => [],
                    'breed'                             => [],
                    'sex'                               => [],
                    'parents'                           => [],
                    'traits'                            => [],
                    'calming_options'                   => [],
                    'previous_vet'                      => [
                        'name'                          => $pet->previous_vet ? $pet->previous_vet->name : '',
                        'address'                       => $pet->previous_vet ? $pet->previous_vet->address : '',
                        'phone_number'                  => $pet->previous_vet ? $pet->previous_vet->phone_number : '',
                    ],
                    'membership_plan'                   => [
                        'id'                            => $pet->getActiveMembershipPlan()->membership_plan_id,
                        'name'                          => $pet->getActiveMembershipPlan()->membership_plan->name,
                        'init_date'                     => $pet->getActiveMembershipPlan()->init_date,
                        'exp_date'                      => $pet->getActiveMembershipPlan()->exp_date,
                    ],
                ];

                if ($pet->specie) {
                    $pet_profile['specie'] = [
                        'id' => $pet->specie->id,
                        'name' => $pet->specie->name,
                    ];
                }

                $pet_profile['breed'] = [
                    'id' => $pet->breed->id,
                    'name' => $pet->breed->name,
                ];

                $pet_profile['sex'] = [
                    'id' => $pet->sex->id,
                    'name' => $pet->sex->name,
                    'abbreviation' => $pet->sex->abbreviation,
                ];

                foreach ($pet->parents as $parent) {
                    $parent_data = [
                        'id' => $parent->id,
                        'first_name' => $parent->first_name,
                        'last_name' => $parent->last_name,
                        'email' => $parent->email,
                    ];

                    $pet_profile['parents'][] = $parent_data;
                }

                foreach ($pet->traits as $trait) {

                    if (!isset($pet_profile['traits'][$trait->type])) {
                        $data[$trait->type] = [];
                    }

                    $pet_profile['traits'][$trait->type][] = [
                        'id'    => $trait->id,
                        'name'  => $trait->name
                    ];
                }

                foreach ($pet->calming_options as $option) {
                    $pet_profile['calming_options'][] = [
                        'id' => $option->id,
                        'name' => $option->name,
                    ];
                }

                return $pet_profile;

            }, $this->all())
        ];
    }
}
