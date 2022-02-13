<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Vaccines list
    |--------------------------------------------------------------------------
    |
    | Here you may configure the list of vaccines to show on the PDF of the pet’s vaccination record
    | Those are the product codes of the vaccines group by pet_specie_id
    |
    */
    'record_pdf' => [
        '1' => [ //dog
            'list' => [
                'PV1', 'PV2', 'PV3', 'PV4', 'PV5', 'PV6', 'PV7', 'PV8'
            ]
        ],
        '2' => [ //cat
            'list' => [
                'PV9', 'PV2', 'PV10', 'PV11', 'PV12', 'PV13', 'PV14', 'PV15', 'PV16', 'PV3'
            ]
        ],
    ],

];
