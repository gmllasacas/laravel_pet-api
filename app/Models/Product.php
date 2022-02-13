<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'active',
        'ezyvet_product_id',
        'name',
        'code',
        'product_group_id',
        'description',
        'warning',
        'is_sold',
        'is_purchased',
        'is_container',
        'product_identifier',
        'product_schedule_or_class',
        'is_derived_price',
        'type',
    ];

    /**
     * Group linked to the product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function group()
    {
        return $this->belongsTo(ProductGroup::class, 'product_group_id', 'id');
    }
}
