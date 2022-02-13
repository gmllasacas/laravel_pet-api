<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'pet_id'      => 'required|numeric|exists:pets,id',
            'type_id'     => 'required|numeric|exists:appointment_types,id',
            'status_id'   => 'required|numeric|exists:appointment_statuses,id',
            'start_at'    => 'required|date_format:Y-m-d H:i:s',
            'description' => 'nullable|string|max:255',
        ];
    }
}
