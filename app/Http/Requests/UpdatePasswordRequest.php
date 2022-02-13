<?php

namespace App\Http\Requests;

use App\Classes\Rules\AppPassword;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'current_password'          => 'required|string|max:255',
            'new_password'              => ['required', 'string', AppPassword::min(6)->mixedCase()->numbers()],
            'new_password_confirmation' => 'required|string|same:new_password',
        ];
    }
}
