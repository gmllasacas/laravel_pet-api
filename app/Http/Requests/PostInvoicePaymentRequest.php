<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostInvoicePaymentRequest extends FormRequest
{
    /**
     * Post payment for invoice request
     *
     * @return array
     */
    public function rules()
    {
        return [
            'invoice_id' => 'required|exists:invoices,id',
            'payment_method_id' => 'required|exists:pj_payment_methods,id',
        ];
    }
}
