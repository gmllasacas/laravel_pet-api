<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Config;

class AppointmentTypeCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if (Config::get('ezyvet.url') == 'https://api.ezyvet.com/v1') {
            return [
                'data' => array_filter(
                    array_map(function ($visit_reason) {
                        // Temporary filter for production visit reason IDs
                        $valid_types = [1, 8, 9, 21, 27, 28, 29];

                        if (in_array($visit_reason->id, $valid_types)) {
                            return [
                                'id' => $visit_reason->id,
                                'name' => $visit_reason->name,
                                'default_duration' => $visit_reason->default_duration,
                            ];
                        }

                    }, $this->all())
                )
            ];
        }

        return [
            'data' => array_map(function ($visit_reason) {
                return [
                    'id'                => $visit_reason->id,
                    'name'              => $visit_reason->name,
                    'default_duration'  => $visit_reason->default_duration,
                ];
            }, $this->all())
        ];
    }
}
