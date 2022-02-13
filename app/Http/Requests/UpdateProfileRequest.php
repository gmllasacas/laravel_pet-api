<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name'            => 'sometimes|string|max:255',
            'last_name'             => 'sometimes|string|max:255',
            'image'                 => 'nullable|max:255',
            'phone_number'          => 'nullable|regex:/^[0-9]+$/|min:3|max:20',
            'address'               => 'nullable|string|max:100',
            'address2'              => 'nullable|string|max:50',
            'city'                  => 'nullable|string|max:100',
            'state_code'            => 'nullable|string|size:2|exists:us_states,code',
            'zip_code'              => 'nullable|string|max:20',
            'preferred_location'    => 'nullable|numeric',
        ];
    }
}
