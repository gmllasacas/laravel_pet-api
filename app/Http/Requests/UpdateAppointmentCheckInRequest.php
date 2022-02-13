<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentCheckInRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'check_in_questions' => 'required|array',
            'check_in_questions.*.question' => 'required|string|max:255',
            'check_in_questions.*.answer' => 'required|string|max:255',
        ];
    }
}
