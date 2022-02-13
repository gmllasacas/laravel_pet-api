<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'active',
        'ezyvet_vaccination_id',
        'ezyvet_vet_id',
        'ezyvet_consult_id',
        'product_id',
        'ezyvet_animal_id',
        'qty',
        'description',
        'notes',
        'date_of_administration',
        'date_of_next_administration'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'ezyvet_animal_id', 'ezyvet_animal_id');
    }

    public function vet()
    {
        return $this->belongsTo(Veterinarian::class, 'ezyvet_vet_id');
    }
}
