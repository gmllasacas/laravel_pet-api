<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePetExperienceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'experience_questions' => 'required|array',
            'experience_questions.*.question' => 'required|string|max:255',
            'experience_questions.*.answer' => 'required|string|max:255',
        ];
    }
}
