<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePetMembershipPlanRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'membership_plan_id'    => 'required|numeric|exists:membership_plans,id',
            'payment_method_id'     => 'required|numeric|exists:pj_payment_methods,id',
        ];
    }
}
