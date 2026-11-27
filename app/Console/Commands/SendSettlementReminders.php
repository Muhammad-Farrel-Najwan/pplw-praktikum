<?php

namespace App\Console\Commands;

use App\Enums\PaymentType;
use App\Models\Booking;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendSettlementReminders extends Command
{
    protected $signature = 'bookings:send-settlement-reminders';

    protected $description = 'Kirim pengingat pelunasan DP 24 jam dan 3 jam sebelum batas';

    public function handle(NotificationService $notifications): int
    {
        $count = 0;

        Booking::query()
            ->confirmed()
            ->where('payment_type', PaymentType::Dp)
            ->whereColumn('paid_amount', '<', 'total_price')
            ->where('start_at', '>', now())
            ->with(['user', 'field.venue'])
            ->orderBy('id')
            ->chunkById(100, function ($bookings) use ($notifications, &$count): void {
                foreach ($bookings as $booking) {
                    $deadline = $booking->settlementDeadline();

                    if ($deadline->isPast()) {
                        continue;
                    }

                    if ($deadline->lessThanOrEqualTo(now()->addHours(3)) && $booking->settlement_reminder_3h_at === null) {
                        $notifications->settlementReminder($booking, 3);
                        $booking->update(['settlement_reminder_3h_at' => now()]);
                        $count++;

                        continue;
                    }

                    if ($deadline->lessThanOrEqualTo(now()->addHours(24)) && $booking->settlement_reminder_24h_at === null) {
                        $notifications->settlementReminder($booking, 24);
                        $booking->update(['settlement_reminder_24h_at' => now()]);
                        $count++;
                    }
                }
            });

        $this->info("{$count} pengingat pelunasan dikirim.");

        return self::SUCCESS;
    }
}
