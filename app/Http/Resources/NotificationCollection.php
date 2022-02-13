<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Class NotificationCollection
 * @package App\Http\Resources
 */
class NotificationCollection extends ResourceCollection
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'data' => array_map(function ($item) {

                $notification = $item->toArray();

                return $notification;

            }, $this->all()),
            'total' => $this->count(),
            'limit' => $request->input('limit')
        ];
    }
}
