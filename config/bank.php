<?php

return [
    'transfers' => [
        'min_amount' => env('TRANSFER_MIN_AMOUNT', 1),
        'max_amount' => env('TRANSFER_MAX_AMOUNT'),
    ],

    // F08: Cash out to agent.
    // Placeholder until the admin fee configuration feature is built.
    'cash_out' => [
        'fee_percent' => env('CASH_OUT_FEE_PERCENT', 1.85),
        'min_amount' => env('CASH_OUT_MIN_AMOUNT', 50),
        'max_amount' => env('CASH_OUT_MAX_AMOUNT', 25000),
    ],

    // F10: Customer transfer limits.
    // Customers choose their own limits inside these allowed ranges.
    'limits' => [
        'per_transaction' => [
            'min' => env('LIMIT_PER_TXN_MIN', 100),
            'max' => env('LIMIT_PER_TXN_MAX', 50000),
            'default' => env('LIMIT_PER_TXN_DEFAULT', 25000),
        ],
        'daily' => [
            'min' => env('LIMIT_DAILY_MIN', 500),
            'max' => env('LIMIT_DAILY_MAX', 200000),
            'default' => env('LIMIT_DAILY_DEFAULT', 50000),
        ],
    ],
];