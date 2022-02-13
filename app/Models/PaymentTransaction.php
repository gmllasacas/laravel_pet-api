<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'transaction_id',
        'amount',
        'status',
        'type',
        'additional_data',
    ];

    /**
     * User link
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    const TYPE_INVOICE = 'invoice';
    const TYPE_MEMBERSHIP = 'membership';
    const TYPE_LATE_CANCELLATION = 'late_cancellation';
}
