<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TotalAppointmentsReportRequest extends FormRequest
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
            'status_id'   => 'nullable|numeric|exists:appointment_statuses,id',
            'type_id'     => 'nullable|numeric|exists:appointment_types,id',
        ];
    }
}
