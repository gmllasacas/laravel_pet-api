<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationSettings extends Model
{
    use HasFactory;

    /**
     * Indicates key doesn't increment
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * user_id as primary key
     *
     * @var string
     */
    protected $primaryKey = 'user_id';

    /**
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'appointments_email',
        'appointments_sms',
        'appointments_push_notification',
        'subscription_email',
        'subscription_sms',
        'subscription_push_notification',
    ];

    /**
     * @var array
     */
    protected $casts = [
        'appointments_email' => 'integer',
        'appointments_sms' => 'integer',
        'appointments_push_notification' => 'integer',
        'subscription_email' => 'integer',
        'subscription_sms' => 'integer',
        'subscription_push_notification' => 'integer',
    ];

}
