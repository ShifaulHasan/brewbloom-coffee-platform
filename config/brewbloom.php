<?php

return [

    'demo_logins' => (bool) env('DEMO_LOGINS', false),

    'demo_accounts' => [
        'admin' => 'admin@brewbloom.test',
        'customer' => 'customer@brewbloom.test',
    ],

    'reservation' => [
        'max_days_ahead' => 14,
        'max_active_per_user' => 3,
        // [shuru, shesh], 24 ghontar format-e
        'slots' => [
            ['10:00', '12:00'],
            ['12:00', '14:00'],
            ['14:00', '16:00'],
            ['16:00', '18:00'],
            ['18:00', '20:00'],
            ['20:00', '22:00'],
        ],
    ],

    'loyalty' => [
        'block_points' => 100,   
        'block_value' => 50,     
        'max_share' => 0.5,      
    ],
];
