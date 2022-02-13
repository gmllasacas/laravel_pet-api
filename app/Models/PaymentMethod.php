<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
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
        'name',
        'uses_eftpos_machine',
        'type',
        'commission_rate',
        'surcharge_amount',
        'surcharge_type',
        'ezyvet_created_at',
        'ezyvet_modified_at',
    ];
}
