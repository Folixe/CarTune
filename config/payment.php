<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Payment Configuration - CarTune SCA
    |--------------------------------------------------------------------------
    |
    | Supported Payment Methods:
    | - transfer (Transfer Bank via Master Data Rekening)
    | - cash (Tunai di Bengkel)
    |
    */

    'methods' => [
        'transfer' => 'Transfer Bank',
        'cash' => 'Tunai (Cash di Bengkel)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    |
    | Limits and restrictions for customer transfer payment proof uploads.
    |
    */
    'proof_max_size_kb' => (int) env('PAYMENT_PROOF_MAX_SIZE_KB', 2048),
    'allowed_mimes' => ['jpeg', 'jpg', 'png', 'webp'],
];
