<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'pet_id',
        'user_id',
        'location_id',
        'type_id',
        'status_id',
        'resource_id',
        'start_at',
        'duration',
        'description',
        'ezyvet_appointment_id',
        'ezyvet_contact_id',
        'ezyvet_contact_code',
        'ezyvet_animal_id',
        'ezyvet_animal_code',
        'ezyvet_consult_id',
        'ezyvet_event_group',
        'destination_address',
        'cancel',
        'cancellation_reason',
        'cancellation_reason_text',
    ];

    /**
     * Pet linked to the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Location for the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    /**
     * Type of the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\hasOne
     */
    public function type()
    {
        return $this->hasOne(AppointmentType::class, 'id', 'type_id');
    }

    /**
     * Status of the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function status()
    {
        return $this->belongsTo(AppointmentStatus::class, 'status_id', 'id');
    }

    /**
     * Resource linked to the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function veterinarian()
    {
        return $this->hasOne(Veterinarian::class, 'resource_id', 'resource_id');
    }

    /**
     * Consult linked to the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function consult()
    {
        return $this->hasOne(Consult::class, 'ezyvet_consult_id', 'ezyvet_consult_id');
    }

    /**
     * Questions related to the appointment
     *
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function checkin_questions()
    {
        return $this->hasMany(CheckInQuestion::class);
    }
}
