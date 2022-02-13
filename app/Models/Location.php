<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'image',
        'name',
        'primary_address',
        'secondary_address',
        'city',
        'state_code',
        'zip_code',
        'phone_number',
        'timezone',
    ];

    /**
     * Get weekdays open hours
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function weekdays()
    {
        return $this->hasMany(LocationWeekdays::class, 'location_id', 'id');
    }

    /**
     * Get special cases open hours
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function open_hours_special_cases()
    {
        return $this->hasMany(LocationOpenHoursSpecialCase::class, 'location_id', 'id');
    }

    /**
     * Return open hours for a specific weekday
     *
     * @param string $abbreviation
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getWeekday(string $abbreviation)
    {
        return $this->weekdays()->where('abbreviation', $abbreviation)->get();
    }

    /**
     * Get special cases by date
     *
     * @param string $date
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getOpenHoursSpecialCase(string $date)
    {
        return $this->open_hours_special_cases()->where('date', $date)->get();
    }
}
