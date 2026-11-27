<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Aturan Booking
    |--------------------------------------------------------------------------
    */

    'booking' => [
        'window_days' => (int) env('BOOKING_WINDOW_DAYS', 30),
        'payment_timeout_minutes' => (int) env('PAYMENT_TIMEOUT_MINUTES', 15),
        'max_duration_hours' => (int) env('BOOKING_MAX_DURATION_HOURS', 12),
    ],

];
