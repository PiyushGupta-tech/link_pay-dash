<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Referral code → redirect path (role mapping)
    |--------------------------------------------------------------------------
    | When a user logs in and enters a referral code that matches their own
    | code, they are redirected to the path below. Use uppercase code as key.
    */
    'redirect_map' => [
        'LP001' => '/user/referral-merchants',   // Referral panel
        'LP002' => '/user/referral-merchants',   // Referral panel
        'LP003' => '/user/referral-merchants',   // Referral panel
        'LP004' => '/user/referral-merchants',   // Referral panel
        'LP005' => '/user/referral-merchants',   // Referral panel
        'LP006' => '/user/referral-merchants',   // Referral panel
        'LP007' => '/user/referral-merchants',   // Referral panel
        'LP008' => '/user/referral-merchants',   // Referral panel
        'LP009' => '/user/referral-merchants',   // Referral panel
        'LP010' => '/user/referral-merchants',   // Referral panel
    ],

    /*
    |--------------------------------------------------------------------------
    | Default redirect when code has no mapping
    |--------------------------------------------------------------------------
    */
    'default_redirect' => '/user/referral-merchants',
];
