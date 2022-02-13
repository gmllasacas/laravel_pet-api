<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'pet_specie_id',
        'pet_breed_id',
        'pet_sex_id',
        'age',
        'weight',
        'microchip_id',
        'adoption_date',
        'experienced_aggression',
        'favorite_toy',
        'photo_url',
        'notes',
        'ezyvet_animal_id',
        'ezyvet_animal_code',
        'is_secondary_authorized_person',
        'secondary_authorized_person_name',
    ];

    /**
     * User parents of the pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function parents()
    {
        return $this->belongsToMany(User::class, 'pet_parents');
    }

    /**
     * The traits that belongs to the pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function traits()
    {
        return $this->belongsToMany(PetTrait::class, 'pet_traits_map');
    }

    /**
     * Specie linked to the pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function specie()
    {
        return $this->hasOne(PetSpecie::class, 'id', 'pet_specie_id');
    }

    /**
     * Breed linked to the pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function breed()
    {
        return $this->hasOne(PetBreed::class, 'id', 'pet_breed_id');
    }

    /**
     * Pet's sex
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function sex()
    {
        return $this->hasOne(PetSex::class, 'id', 'pet_sex_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'ezyvet_animal_id', 'ezyvet_animal_id');
    }

    public function experience_questions()
    {
        return $this->hasMany(ExperienceQuestions::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'ezyvet_animal_id', 'ezyvet_animal_id');
    }

    /**
     * Visit history of the pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function visits()
    {
        return $this->appointments()->whereNotNull('ezyvet_consult_id');
    }

    /**
     * Calming options
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function calming_options()
    {
        return $this->belongsToMany(PetCalmingOption::class, 'pet_calming_options_map');
    }

    /**
     * Insurance added to a pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function insurances()
    {
        return $this->hasMany(PetInsurance::class, 'pet_id', 'id');
    }

    /**
     * Previous veterinarian
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function previous_vet()
    {
        return $this->hasOne(PreviousVet::class, 'pet_id', 'id');
    }

    /**
     * Returns the current insurance for a pet
     *
     * @return Model|\Illuminate\Database\Eloquent\Relations\HasMany|object|null
     */
    public function currentInsurance()
    {
        return $this->insurances()->where('active', 1)->first();
    }

    /**
     * Pre-visit plan linked to the pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function pre_visit_plan()
    {
        return $this->hasOne(PetPreVisitPlan::class);
    }

    /**
     * Returns next appointments
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function future_appointments()
    {
        return $this->appointments()
            ->where('start_at', '>', strtotime("now"))
            ->where('cancel', 0);
    }

    /**
     * Retusn membership plans for the specific pet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function membership_plans()
    {
        return $this->hasMany(PetMembershipPlan::class, 'pet_id', 'id')
                    ->orderBy('created_at', 'DESC')
                    ->orderBy('init_date', 'DESC');
    }

    /**
     * Returns the current active plan
     *
     * @return Model|\Illuminate\Database\Eloquent\Relations\HasMany|object|null
     */
    public function getActiveMembershipPlan()
    {
        return $this->membership_plans()->where('status', 'active')->first();
    }
}
