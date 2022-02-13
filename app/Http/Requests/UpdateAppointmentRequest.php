<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'pet_id' => 'required|numeric|exists:pets,id',
            'status_id' => 'required|numeric|exists:appointment_statuses,id',
            'description' => 'nullable|string|max:255',
        ];
    }
}
