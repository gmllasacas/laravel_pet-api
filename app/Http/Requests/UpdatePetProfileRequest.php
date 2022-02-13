<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePetProfileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'                                          => 'nullable|string|max:255',
            'specie_id'                                     => 'nullable|numeric|exists:pet_species,id',
            'breed_id'                                      => 'nullable|numeric|exists:pet_breeds,id,pet_specie_id,' . $this->specie_id,
            'sex_id'                                        => 'nullable|numeric|exists:pet_sexes,id',
            'age'                                           => 'nullable|numeric|max:50',
            'weight'                                        => 'nullable|numeric|max:200',
            'microchip_id'                                  => 'nullable|string|max:255',
            'birthday'                                      => 'nullable|date|date_format:m/d/Y',
            'adoption_date'                                 => 'nullable|date|date_format:m/d/Y',
            'experienced_aggression'                        => 'nullable|string|max:255',
            'insurance'                                     => 'nullable|boolean',
            'favorite_toy'                                  => 'nullable|string|max:255',
            'favorite_treat'                                => 'nullable|string|max:255',
            'photo_url'                                     => 'nullable|string|max:255',
            'pet_traits'                                    => 'nullable|array',
            'pet_traits.*.pet_trait_id'                     => 'required|numeric|exists:pet_traits,id',
            'pet_calming_options'                           => 'nullable|array',
            'pet_calming_options.*.pet_calming_option_id'   => 'required|numeric|exists:pet_calming_options,id',
            'previous_vet'                                  => 'nullable|array',
            'previous_vet.name'                             => 'nullable|string|max:255',
            'previous_vet.address'                          => 'nullable|string|max:255',
            'previous_vet.phone_number'                     => 'nullable|string|max:255',
            'is_secondary_authorized_person'                => 'nullable|boolean',
            'secondary_authorized_person_name'              => 'required_if:is_secondary_authorized_person,1',
        ];
    }
}
