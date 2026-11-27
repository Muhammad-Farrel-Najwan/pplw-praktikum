<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Refund;
use App\Models\User;
use App\Models\Venue;
use App\Notifications\AppNotification;
use Illuminate\Support\Number;

class NotificationService
{
    public function send(
        User $user,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
        string $level = 'info',
        array $data = [],
    ): void {
        $user->notify(
            (new AppNotification($title, $message, $actionUrl, $actionLabel, $level, $data))->afterCommit()
        );
    }

    public function bookingConfirmed(Booking $booking): void
    {
        $user = $booking->user;

        if ($user === null) {
            return;
        }

        $this->send(
            $user,
            'Booking terkonfirmasi',
            'Booking '.$booking->code.' untuk '.$booking->field->name.' pada '.$booking->start_at->translatedFormat('d M Y H:i').' sudah terkonfirmasi.',
            route('bookings.show', $booking),
            'Lihat Booking',
            'success',
            ['booking_id' => $booking->id],
        );
    }

    public function bookingExpired(Booking $booking): void
    {
        $user = $booking->user;

        if ($user === null) {
            return;
        }

        $this->send(
            $user,
            'Booking kedaluwarsa',
            'Booking '.$booking->code.' kedaluwarsa karena pembayaran tidak diselesaikan dalam batas waktu.',
            route('bookings.show', $booking),
            'Lihat Booking',
            'warning',
            ['booking_id' => $booking->id],
        );
    }

    public function bookingCancelled(Booking $booking, string $reason): void
    {
        $user = $booking->user;

        if ($user === null) {
            return;
        }

        $this->send(
            $user,
            'Booking dibatalkan',
            'Booking '.$booking->code.' dibatalkan. Alasan: '.$reason,
            route('bookings.show', $booking),
            'Lihat Booking',
            'warning',
            ['booking_id' => $booking->id],
        );
    }

    public function settlementReminder(Booking $booking, int $hours): void
    {
        $user = $booking->user;

        if ($user === null) {
            return;
        }

        $this->send(
            $user,
            'Pengingat pelunasan',
            'Sisa pembayaran booking '.$booking->code.' sebesar '.Number::currency($booking->settlementAmount(), 'IDR', 'id').' harus dilunasi sebelum '.$booking->settlementDeadline()->translatedFormat('d M Y H:i').'.',
            route('bookings.show', $booking),
            'Lunasi Sekarang',
            'warning',
            ['booking_id' => $booking->id, 'hours' => $hours],
        );
    }

    public function refundStatus(Refund $refund): void
    {
        $user = $refund->booking->user;

        if ($user === null) {
            return;
        }

        $statusLabel = $refund->status->label();
        $message = 'Refund untuk booking '.$refund->booking->code.' sebesar '.Number::currency($refund->amount, 'IDR', 'id').' berstatus '.$statusLabel.'.';

        $this->send(
            $user,
            'Status refund: '.$statusLabel,
            $message,
            route('bookings.show', $refund->booking),
            'Lihat Booking',
            $refund->status->value === 'failed' ? 'error' : 'info',
            ['refund_id' => $refund->id],
        );
    }

    public function venueApproval(Venue $venue, string $title, string $message): void
    {
        $this->send(
            $venue->owner,
            $title,
            $message,
            route('owner.venues.show', $venue),
            'Lihat Venue',
            'info',
            ['venue_id' => $venue->id],
        );
    }

    public function ownerReply(Booking $booking): void
    {
        $user = $booking->user;

        if ($user === null) {
            return;
        }

        $this->send(
            $user,
            'Balasan pemilik venue',
            'Pemilik venue membalas review Anda untuk booking '.$booking->code.'.',
            route('bookings.show', $booking),
            'Lihat Review',
            'info',
            ['booking_id' => $booking->id],
        );
    }
}
