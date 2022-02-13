<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'annual_price',
        'fear_free_experience',
        'free_app_access',
        'free_comfort_visits',
        'free_telehealth',
        'free_in_person_exam',
        'appointment_turnaround',
        'core_vaccines',
        'new_member_kit'
    ];
}
