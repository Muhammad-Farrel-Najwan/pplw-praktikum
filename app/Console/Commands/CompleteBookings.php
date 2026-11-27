<?php

namespace App\Console\Commands;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Console\Command;

class CompleteBookings extends Command
{
    protected $signature = 'bookings:complete';

    protected $description = 'Tandai booking Confirmed sebagai Completed setelah jam selesai terlewati';

    public function handle(): int
    {
        $count = Booking::query()
            ->confirmed()
            ->where('end_at', '<=', now())
            ->update([
                'status' => BookingStatus::Completed->value,
                'completed_at' => now(),
            ]);

        $this->info("{$count} booking ditandai selesai.");

        return self::SUCCESS;
    }
}
