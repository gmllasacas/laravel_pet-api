<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceLine extends Model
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
        'invoice_id',
        'product_id',
        'ezyvet_consult_id',
        'ezyvet_animal_id',
        'location_id',
        'staff_user_id',
        'name',
        'quantity',
        'discount',
        'price',
        'price_tax',
        'standard_price',
        'standard_price_tax',
        'total',
        'total_tax',
        'tax_percent',
        'tax_code',
        'status',
        'ownership_id',
        'active',
        'ezy_vet_created_at',
        'ezy_vet_modified_at'
    ];

    /**
     * Return its invoice
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'id');
    }
}
