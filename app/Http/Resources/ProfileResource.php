<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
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
            'id'                    => $this->id,
            'role'                  => $this->role,
            'image'                 => $this->image,
            'first_name'            => $this->first_name,
            'last_name'             => $this->last_name,
            'email'                 => $this->email,
            'phone_number'          => $this->phone_number,
            'address'               => count($this->addresses) > 0 ? $this->addresses[0]->address : '',
            'address2'              => count($this->addresses) > 0 ? $this->addresses[0]->address2 : '',
            'city'                  => count($this->addresses) > 0 ? $this->addresses[0]->city : '',
            'state_code'            => count($this->addresses) > 0 ? $this->addresses[0]->state_code : '',
            'zip_code'              => count($this->addresses) > 0 ? $this->addresses[0]->zip_code : '',
            'preferred_location'    => $this->preferred_location,
            'accepts_legal'         => $this->accepts_legal,
            'accepts_sms'           => $this->accepts_sms,
            'ezyvet_contact_id'     => $this->ezyvet_contact_id,
            'ezyvet_contact_code'   => $this->ezyvet_contact_code,
            'payjunction_id'        => $this->payjunction_id
        ];
    }
}
