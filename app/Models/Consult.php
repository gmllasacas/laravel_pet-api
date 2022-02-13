<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consult extends Model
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
        'ezyvet_consult_id',
        'ezyvet_ownership_id',
        'ezyvet_animal_id',
        'ezyvet_vet_id',
        'code',
        'date',
        'description',
        'ezyvet_referring_vet_contact_id',
        'ezyvet_referring_clinic_id',
        'ezyvet_presenting_problem_link_list'
    ];

    public function setEzyvetPresentingProblemLinkListAttribute($value)
    {
        $this->attributes['ezyvet_presenting_problem_link_list'] = json_encode($value);
    }

    /**
     * Veterinarian linked to the consult
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function veterinarian()
    {
        return $this->hasOne(Veterinarian::class, 'id', 'ezyvet_vet_id');
    }

    /**
     * Problems linked to a pet in a consult
     *
     * @return mixed
     */
    public function getPetProblems()
    {
        return PetProblem::whereIn('id', json_decode($this->ezyvet_presenting_problem_link_list))->get();
    }

    /**
     * Pet linked to the consult
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function pet()
    {
        return $this->hasOne(Pet::class, 'ezyvet_animal_id', 'ezyvet_animal_id');
    }

    /**
     * Appointment linked to the consult
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function appointment()
    {
        return $this->hasOne(Appointment::class, 'ezyvet_consult_id', 'ezyvet_consult_id');
    }

    /**
     * Prescription linked to the consult
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function prescription()
    {
        return $this->hasOne(Prescription::class, 'ezyvet_consult_id', 'ezyvet_consult_id');
    }
}
