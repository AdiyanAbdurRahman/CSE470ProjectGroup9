<?php

return [
    'transfers' => [
        'min_amount' => env('TRANSFER_MIN_AMOUNT', 1),
        'max_amount' => env('TRANSFER_MAX_AMOUNT'),
    ],
];
