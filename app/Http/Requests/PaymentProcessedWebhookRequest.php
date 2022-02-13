<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentProcessedWebhookRequest extends FormRequest
{
    public function rules()
    {
        return [
            'id' => 'required|string',
            'type' => 'required|string',
            'data.transactionId' => 'required',
        ];
    }
}
