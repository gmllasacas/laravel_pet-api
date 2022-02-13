<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationWeekdays extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * Name and abbreviation
     * Sunday – Sun
     * Monday – Mon
     * Tuesday – Tue
     * Wednesday – Wed
     * Thursday – Thu
     * Friday – Fri
     * Saturday – Sat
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
        'abbreviation',
        'open_hours',
    ];
}
