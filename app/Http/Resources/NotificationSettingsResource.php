<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationSettingsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'appointments_email'                => $this->appointments_email ?? null,
            'appointments_sms'                  => $this->appointments_sms ?? null,
            'appointments_push_notification'    => $this->appointments_push_notification ?? null,
            'subscription_email'                => $this->subscription_email ?? null,
            'subscription_sms'                  => $this->subscription_sms ?? null,
            'subscription_push_notification'    => $this->subscription_push_notification ?? null,
        ];
    }
}
