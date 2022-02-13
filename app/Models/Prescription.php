<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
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
        'ezyvet_prescription_id',
        'ezyvet_animal_id',
        'ezyvet_consult_id',
        'ezyvet_prescribing_vet_user_id',
        'date_of_prescription',
    ];

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class, 'prescription_id');
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'ezyvet_animal_id', 'ezyvet_animal_id');
    }

    public function vet()
    {
        return $this->belongsTo(Veterinarian::class, 'ezyvet_prescribing_vet_user_id');
    }
}
