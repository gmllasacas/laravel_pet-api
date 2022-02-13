<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TotalMembershipsReportRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'start_at' => 'required|date_format:Y-m-d H:i:s',
            'end_at' => 'required|date_format:Y-m-d H:i:s',
            'membership_plan_id' => 'nullable|numeric|exists:membership_plans,id',
        ];
    }
}
