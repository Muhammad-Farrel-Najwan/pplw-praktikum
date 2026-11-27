<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('bookings:expire-pending')->everyMinute()->withoutOverlapping(10);
Schedule::command('bookings:cancel-unpaid-dp')->everyMinute()->withoutOverlapping(10);
Schedule::command('bookings:complete')->everyMinute()->withoutOverlapping(10);
Schedule::command('bookings:send-settlement-reminders')->everyMinute()->withoutOverlapping(10);
