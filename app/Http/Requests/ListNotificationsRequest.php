<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ListNotificationsRequest
 * @package App\Http\Requests
 */
class ListNotificationsRequest extends FormRequest
{
    /**
     * @return string[]
     */
    public function rules()
    {
        return [
            'limit' => 'nullable|integer|min:1',
            'offset' => 'nullable|integer|min:0',
        ];
    }
}
