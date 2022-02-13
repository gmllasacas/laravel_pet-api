<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetResourceAvailabilityRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_id' => 'required|numeric|exists:appointment_types,id',
            'date' => 'required|date_format:d-m-Y',
        ];
    }
}
