<?php

namespace App\Models;

use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Config;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, CanResetPassword;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role',
        'image',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'preferred_location',
        'password',
        'accepts_legal',
        'accepts_sms',
        'ezyvet_contact_id',
        'ezyvet_contact_code',
        'payjunction_id',
        'ezyvet_contact_detail_email_id',
        'ezyvet_contact_detail_phone_number_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The notification setting for the specific user
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function notification_settings()
    {
        return $this->hasOne(NotificationSettings::class, 'user_id');
    }

    /**
     * The pets that belongs to the user
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function pets()
    {
        return $this->belongsToMany(Pet::class, 'pet_parents');
    }

    /**
     * Remove all old tokens
     *
     * @var void
     */
    public function removeTokens(): void
    {
        foreach($this->tokens as $token) {
            $token->revoke();
            $token->delete();
        }
    }

    /**
     * Return scopes for the specific role
     *
     * @return array
     */
    public function getScopes(): array
    {
        return Config::get('roles.' . $this->role . '.scopes') ?? [];
    }

    /**
     * The icons that belongs to the user
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function icons()
    {
        return $this->hasMany(ProfileIcon::class);
    }

    /**
     * The addresses that belongs to the user
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function addresses()
    {
        return $this->hasMany(UserAddress::class, 'user_id');
    }

    /**
     * Return payments linked to the user
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'ezyvet_contact_id', 'ezyvet_contact_id');
    }

    /**
     * Return the user payment methods
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payment_methods()
    {
        return $this->hasMany(PjPaymentMethod::class, 'user_id');
    }
}
