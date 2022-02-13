<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class PetMembershipPlanCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'data' => array_map(function ($plan) {
                return [
                    'id' => $plan->membership_plan_id,
                    'name' => $plan->membership_plan->name,
                    'status' => $plan->status,
                    'init_date' => $plan->init_date,
                    'end_date' => $plan->exp_date,
                ];
            }, $this->all())
        ];
    }
}
