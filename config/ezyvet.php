<?php

return [

    /*
    |--------------------------------------------------------------------------
    | EzyVet Credentials and connection data
    |--------------------------------------------------------------------------
    |
    */

    'url' => env('EZYVET_URL', 'https://api.trial.ezyvet.com/v1'),
    'partner_id' => env('EZYVET_PARTNER_ID'),
    'client_id' => env('EZYVET_CLIENT_ID'),
    'client_secret' => env('EZYVET_CLIENT_SECRET'),
    'token_refresh_time_minutes' => env('EZYVET_TOKEN_REFRESH_TIME_MINUTES', 60),
    'grant_type' => 'client_credentials',
    'scope' => 'write-contact, read-contact, read-animal, write-animal, read-animal, read-species, read-breed, read-sex,
                write-appointment, read-appointment, read-appointmentstatus, read-appointmenttype, read-resource,
                read-prescription, read-prescriptionitem, read-productgroup, read-product, read-consult, read-vaccination,
                read-contactdetail, read-contactdetailtype, write-communication, read-user, write-attachment, read-attachment,
                read-user, read-presentingproblem, read-presentingproblemlink, read-payment, read-paymentmethod,
                read-invoice, read-invoiceline, read-communication, read-address',

    /*
    |--------------------------------------------------------------------------
    | Appointments default statuses
    |
    | When an appointment is created it has a status for EzyVet, also,
    | when an appointment finish the check-in process has a different status for EzyVet.
    |--------------------------------------------------------------------------
    |
    */

    'appointment' => [
        'status' => env('EZYVET_URL') == 'https://api.ezyvet.com/v1' ? [
            'created' => 2,
            'previsit_questionnaire_filled' => 19,
            'checked_in' => 16,
        ] : [
            'created' => 2,
            'previsit_questionnaire_filled' => 7,
            'checked_in' => 8,
        ]
    ],


];
