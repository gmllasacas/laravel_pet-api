<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetMembershipPlan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'pet_id',
        'membership_plan_id',
        'transaction_id',
        'status',
        'init_date',
        'exp_date',
    ];

    /**
     * Returns the specific membership plan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function membership_plan()
    {
        return $this->hasOne(MembershipPlan::class, 'id', 'membership_plan_id');
    }

    /**
     * Returns the pet that has the specific plan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'id');
    }
}
