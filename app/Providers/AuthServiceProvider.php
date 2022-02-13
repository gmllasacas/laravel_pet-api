<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Passport::routes();

        Passport::tokensExpireIn(now()->addDays(1));
        Passport::refreshTokensExpireIn(now()->addDays(1));
        Passport::personalAccessTokensExpireIn(now()->addDays(1));

        Passport::tokensCan([
            'order:create'                  => 'Create a new order',
            'profile:create'                => 'Register new users',
            'profile:get'                   => 'Get user data',
            'profile:update'                => 'Update user data',
            'profile:icon:create'           => 'Create a new profile icon',
            'profile:icon:list'             => 'List all icons of a profile',
            'profile:icon:update'           => 'Update the icon of a profile',
            'profile:payment'               => 'Handle payment and payment methods for a profile',
            'user:update-password'          => 'Update user password',
            'user:reset-password'           => 'Update user password',
            'location:list'                 => 'List all locations',
            'notification-settings:get'     => 'Get the notification settings for a user',
            'notification-settings:update'  => 'Update the notification settings for a user',
            'pet:list'                      => 'List pet profiles',
            'pet:create'                    => 'Create a new pet profile',
            'pet:get'                       => 'Get a specific pet profile',
            'pet:update'                    => 'Update a specific pet profile',
            'pet-species:list'              => 'List available species',
            'pet-breeds:list'               => 'List available breeds',
            'pet-sexes:list'                => 'List available sexes',
            'pet:get-visit'                 => 'Get visits data and history',
            'pet-insurance:create'          => 'Create a new pet insurance',
            'pet-insurance:get'             => 'Get a specific pet insurance',
            'pet-insurance:update'          => 'Update a specific pet insurance',
            'pet-insurance:delete'          => 'Delete a specific pet insurance',
            'pet-membership-plan:store'     => 'Store a new membership plan',
            'media:upload'                  => 'Upload media files',
            'appointment-type:get'          => 'List all visit reason options',
            'appointment:list'              => 'List appointments by user and pet',
            'appointment:create'            => 'Create a new pet appointment',
            'appointment:get'               => 'Get a specific pet appointment',
            'appointment:update'            => 'Update a specific pet appointment',
            'appointment:cancel'            => 'Cancel a specific pet appointment',
            'resource:get-availability'     => 'Get the availability for a specific resource',
            'notifications:handle'          => 'Handle notifications and devices per user',
            'payment:get'                   => 'Get info related to payments',
            'report:get'                   => 'Get various reports',
        ]);

        Passport::setDefaultScope([]);
    }
}
