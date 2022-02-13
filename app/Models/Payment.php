<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'ezyvet_contact_id',
        'details',
        'amount',
        'date',
        'available',
        'allocated',
        'cash_amount',
        'cash_change',
        'rounding_factor',
        'comments',
        'method',
        'ownership_id',
        'status',
        'active',
        'ezy_vet_created_at',
        'ezy_vet_modified_at'
    ];

    /**
     * Invoices linked to the payment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invoices()
    {
        return $this->hasMany(PaymentInvoice::class, 'payment_id', 'id');
    }

    /**
     * Payment Method
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function payment_method()
    {
        return $this->belongsTo(PaymentMethod::class, 'method', 'id');
    }
}
