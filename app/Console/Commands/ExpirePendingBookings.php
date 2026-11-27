<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class ExpirePendingBookings extends Command
{
    protected $signature = 'bookings:expire-pending';

    protected $description = 'Expire booking Pending Payment yang melewati batas 5 menit';

    public function handle(PaymentService $paymentService): int
    {
        $count = 0;

        Booking::query()
            ->pendingPayment()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($bookings) use ($paymentService, &$count): void {
                foreach ($bookings as $booking) {
                    $paymentService->expireBooking($booking);
                    $count++;
                }
            });

        $this->info("{$count} booking kedaluwarsa diproses.");

        return self::SUCCESS;
    }
}
