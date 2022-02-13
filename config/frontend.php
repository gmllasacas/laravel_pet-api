<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Front End information
    |--------------------------------------------------------------------------
    | Initially here are going to be the different URLs
    |
    */

    'web' => [

        'url' => env('WEB_URL', 'https://example.com'),

        'fear_free_url' => env('FEAR_FREE_URL', env('WEB_URL', 'https://example.com')),

    ],

    'logo_url' => env('APP_LOGO_URL', ''),

    'mobile' => [],

];
