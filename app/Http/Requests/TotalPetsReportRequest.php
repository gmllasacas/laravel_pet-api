<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TotalPetsReportRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'end_at' => 'required|date_format:Y-m-d H:i:s',
            'specie_id' => 'nullable|numeric|exists:pet_species,id',
        ];
    }
}
