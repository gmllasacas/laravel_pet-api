<?php

namespace App\Http\Requests;

use App\Classes\Rules\AppPassword;
use Illuminate\Foundation\Http\FormRequest;

class StoreProfileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'role'          => 'required|string|in:admin,pet_parent,second_pet_parent',
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|string|email|unique:users',
            'password'      =>  ['required', 'string', AppPassword::min(6)->mixedCase()->numbers()],
            'accepts_legal' => 'required|boolean',
            'accepts_sms'   => 'required|boolean',
        ];
    }
}
