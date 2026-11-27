<?php

namespace App\Jobs;

use App\Enums\CancelledBy;
use App\Enums\RefundTrigger;
use App\Models\Booking;
use App\Services\CancelBookingAction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CancelBookingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $bookingId,
        public string $reason,
        public RefundTrigger $trigger,
        public CancelledBy $cancelledBy = CancelledBy::System,
    ) {}

    public function handle(CancelBookingAction $action): void
    {
        $booking = Booking::query()->find($this->bookingId);

        if ($booking === null) {
            return;
        }

        $action->bySystem($booking, $this->reason, $this->trigger, $this->cancelledBy);
    }
}
