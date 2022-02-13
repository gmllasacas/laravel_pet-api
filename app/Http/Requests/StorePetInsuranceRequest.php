<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePetInsuranceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'carrier'           => 'required|string|max:255',
            'insurance_plan'    => 'required|string|max:255',
            'member_id'         => 'required|string|max:255',
        ];
    }
}
