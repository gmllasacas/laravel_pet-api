<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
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
        'transaction_id',
        'ezyvet_contact_id',
        'ezyvet_consult_id',
        'ezyvet_animal_id',
        'code',
        'subtotal',
        'tax',
        'includes_tax',
        'payment_terms_id',
        'date',
        'date_due',
        'date_approved',
        'approved_by',
        'customer_reference_number',
        'ownership_id',
        'active',
        'ezy_vet_created_at',
        'ezy_vet_modified_at',
        'payment_posted'
    ];

    /**
     * Returns the invoice lines
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invoice_lines()
    {
        return $this->hasMany(InvoiceLine::class, 'invoice_id', 'id');
    }

    /**
     * Pet linked to the invoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'ezyvet_animal_id', 'ezyvet_animal_id');
    }

    /**
     * Payments linked to the invoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(PaymentInvoice::class, 'invoice_id', 'id');
    }

    /**
     * Reference to the user
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'ezyvet_contact_id', 'ezyvet_contact_id');
    }
}
