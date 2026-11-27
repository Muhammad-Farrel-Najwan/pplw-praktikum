<?php

namespace App\Services;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Collection;

class OwnerEarningsService
{
    /**
     * @return array{gross: int, commission: int, net: int, payouts: int, balance: int}
     */
    public function summary(User $owner): array
    {
        $bookings = $this->completedBookings($owner);

        $gross = (int) $bookings->sum('total_price');
        $commission = (int) $bookings->sum(fn (Booking $booking) => $this->commissionFor($booking));
        $net = $gross - $commission;
        $payouts = (int) $owner->payouts()->sum('amount');

        return [
            'gross' => $gross,
            'commission' => $commission,
            'net' => $net,
            'payouts' => $payouts,
            'balance' => $net - $payouts,
        ];
    }

    /**
     * @return Collection<int, array{booking: Booking, gross: int, commission: int, net: int}>
     */
    public function history(User $owner): Collection
    {
        return $this->completedBookings($owner)->map(function (Booking $booking): array {
            $commission = $this->commissionFor($booking);

            return [
                'booking' => $booking,
                'gross' => $booking->total_price,
                'commission' => $commission,
                'net' => $booking->total_price - $commission,
            ];
        });
    }

    public function commissionFor(Booking $booking): int
    {
        return (int) round($booking->total_price * (float) config('platform.commission_percent') / 100);
    }

    /**
     * @return Collection<int, Booking>
     */
    private function completedBookings(User $owner): Collection
    {
        return Booking::query()
            ->with(['field.venue', 'user'])
            ->whereHas('field.venue', fn ($query) => $query->where('owner_id', $owner->id))
            ->where('status', BookingStatus::Completed)
            ->where('source', BookingSource::Online)
            ->orderByDesc('completed_at')
            ->get();
    }
}
