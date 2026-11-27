<?php

namespace App\Console\Commands;

use App\Enums\PaymentType;
use App\Models\Booking;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class CancelUnpaidDpBookings extends Command
{
    protected $signature = 'bookings:cancel-unpaid-dp';

    protected $description = 'Batalkan booking DP yang belum dilunasi sampai 2 jam sebelum jam mulai';

    public function handle(PaymentService $paymentService): int
    {
        $count = 0;

        Booking::query()
            ->confirmed()
            ->where('payment_type', PaymentType::Dp)
            ->whereColumn('paid_amount', '<', 'total_price')
            ->where('start_at', '<=', now()->addHours((int) config('platform.booking.settlement_deadline_hours_before_start')))
            ->orderBy('id')
            ->chunkById(100, function ($bookings) use ($paymentService, &$count): void {
                foreach ($bookings as $booking) {
                    $paymentService->cancelUnpaidDp($booking);
                    $count++;
                }
            });

        $this->info("{$count} booking DP tidak lunas diproses.");

        return self::SUCCESS;
    }
}
