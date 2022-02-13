<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentInvoice extends Model
{
    use HasFactory;

    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'payment_id',
        'invoice_id',
        'allocated_amount'
    ];

    /**
     * Returns the specific payment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function payment_detail()
    {
        return $this->hasOne(Payment::class, 'id', 'payment_id');
    }

    /**
     * Returns the specific invoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function invoice_detail()
    {
        return $this->hasOne(Invoice::class, 'id', 'invoice_id');
    }
}
