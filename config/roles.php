<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Roles and scopes
    |--------------------------------------------------------------------------
    |
    | Here you may configure the scopes by role.
    | This data is set in this config file, but It would be possible
    | manage it from a different source as a data base, or getting the scope
    | direct from the user or token with a different way to do an introspection.
    |
    */

    'admin' => [
        'scopes' => [
            'order:create',
            'user:update-password',
            'profile:create',
            'profile:get',
            'profile:update',
            'profile:icon:create',
            'profile:icon:list',
            'profile:icon:update',
            'profile:payment',
            'location:list',
            'notification-settings:get',
            'notification-settings:update',
            'pet:list',
            'pet:create',
            'pet:get',
            'pet:get-visit',
            'pet:update',
            'pet-species:list',
            'pet-breeds:list',
            'pet-sexes:list',
            'pet-insurance:create',
            'pet-insurance:get',
            'pet-insurance:update',
            'pet-insurance:delete',
            'pet-membership-plan:store',
            'media:upload',
            'appointment-type:get',
            'appointment:list',
            'appointment:create',
            'appointment:get',
            'appointment:update',
            'appointment:cancel',
            'resource:get-availability',
            'notifications:handle',
            'payment:get',
            'report:get',
        ]
    ],
    'pet_parent' => [
        'scopes' => [
            'user:update-password',
            'profile:get',
            'profile:update',
            'profile:icon:create',
            'profile:icon:list',
            'profile:icon:update',
            'profile:payment',
            'location:list',
            'notification-settings:get',
            'notification-settings:update',
            'pet:list',
            'pet:create',
            'pet:get',
            'pet:get-visit',
            'pet:update',
            'pet-species:list',
            'pet-breeds:list',
            'pet-sexes:list',
            'pet-insurance:create',
            'pet-insurance:get',
            'pet-insurance:update',
            'pet-insurance:delete',
            'pet-membership-plan:store',
            'media:upload',
            'appointment-type:get',
            'appointment:list',
            'appointment:create',
            'appointment:get',
            'appointment:update',
            'appointment:cancel',
            'resource:get-availability',
            'notifications:handle',
            'payment:get',
        ]
    ],
    'second_pet_parent' => [
        'scopes' => []
    ],

];
