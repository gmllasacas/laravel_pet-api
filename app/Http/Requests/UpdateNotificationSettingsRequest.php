<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationSettingsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'appointments_email'                => 'required|boolean',
            'appointments_sms'                  => 'required|boolean',
            'appointments_push_notification'    => 'required|boolean',
            'subscription_email'                => 'required|boolean',
            'subscription_sms'                  => 'required|boolean',
            'subscription_push_notification'    => 'required|boolean',
        ];
    }
}
