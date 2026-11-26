<?php

$driver = env('DONATION_DRIVER', 'disabled');

return [
    'driver' => in_array($driver, ['disabled', 'sandbox'], true) ? $driver : 'disabled',
    'checkout_minutes' => 30,
    'test_cards' => [
        '0000000000000001' => 'success',
        '0000000000000002' => 'failure',
    ],
    'test_expiry_month' => '12',
    'test_expiry_year' => '2099',
    'test_cvv' => '000',
];
