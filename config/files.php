<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Files specifications
    |--------------------------------------------------------------------------
    |
    | Here you may configure the files specifications that are allowed upload.
    |
    */

    'user_profile_picture' => [
        'location' => 'user-profile',
        'sizes' => [
            '390x230' => [
                'name'   => '_390x230',
                'width'  => 390,
                'height' => 230
            ],
            '150x100' => [
                'name'   => '_150x100',
                'width'  => 150,
                'height' => 100
            ]
        ]
    ],

    'pet_profile_picture' => [
        'location' => 'pet-profile',
        'sizes' => [
            '390x230' => [
                'name'   => '_390x230',
                'width'  => 390,
                'height' => 230
            ],
            '150x100' => [
                'name'   => '_150x100',
                'width'  => 150,
                'height' => 100
            ]
        ]
    ],

];
