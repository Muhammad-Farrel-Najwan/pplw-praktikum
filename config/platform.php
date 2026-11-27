<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Booking Rules
    |--------------------------------------------------------------------------
    */

    'booking' => [
        'window_days' => 30,
        'payment_timeout_minutes' => 5,
        'dp_minimum_hours_before_start' => 2,
        'settlement_deadline_hours_before_start' => 2,
        'cancellation_cutoff_hours_before_start' => 24,
        'free_cancellation_minutes' => 30,
        'cancellation_fee_percent' => 10,
        'dp_unpaid_refund_percent' => 50,
    ],

    /*
    |--------------------------------------------------------------------------
    | Money
    |--------------------------------------------------------------------------
    */

    'commission_percent' => (float) env('PLATFORM_COMMISSION_PERCENT', 10),

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    */

    'media' => [
        'max_kilobytes' => 2048,
        'mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'venue_max_photos' => 10,
        'field_max_photos' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment
    |--------------------------------------------------------------------------
    */

    'payment' => [
        'gateway' => env('PAYMENT_GATEWAY', 'fake'),
        'methods' => [
            'credit_card',
            'gopay',
            'shopeepay',
            'qris',
            'akulaku',
        ],
        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY'),
            'client_key' => env('MIDTRANS_CLIENT_KEY'),
            'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
            'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | OTP
    |--------------------------------------------------------------------------
    */

    'otp' => [
        'length' => 6,
        'expires_minutes' => 10,
        'max_attempts' => 5,
        'resend_cooldown_seconds' => 60,
        'max_sends_per_hour' => 5,
        'phone_driver' => env('OTP_PHONE_DRIVER', 'log'),
    ],

];
