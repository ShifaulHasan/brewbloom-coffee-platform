<?php

return [

    'demo_logins' => (bool) env('DEMO_LOGINS', false),

    'demo_accounts' => [
        'admin' => 'admin@brewbloom.test',
        'customer' => 'customer@brewbloom.test',
    ],
];