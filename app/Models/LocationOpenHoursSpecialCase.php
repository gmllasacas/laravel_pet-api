<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationOpenHoursSpecialCase extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * Open hours has the format
     * 7:00-12:00
     * 13:30-20:00
     *
     * @var array
     */
    protected $fillable = [
        'location_id',
        'name',
        'date',
        'open_hours',
    ];
}
