<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentMethodRequest extends FormRequest
{
    /**
     * Create payment method request
     *
     * @return array
     */
    public function rules()
    {
        return [
            'card_number' => 'required|string',
            'expiration_date' => 'required|date_format:m/Y|after:today',
        ];
    }
}
