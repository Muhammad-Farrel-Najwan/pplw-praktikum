<?php

namespace App\Services;

use App\Enums\CancelledBy;
use App\Enums\RefundTrigger;
use App\Enums\VenueStatus;
use App\Jobs\CancelBookingJob;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Facades\DB;

class SuspendService
{
    public function __construct(
        private AuditLogger $audit,
        private NotificationService $notifications,
    ) {}

    public function suspendVenue(Venue $venue, User $admin, string $reason): void
    {
        if ($venue->isSuspended()) {
            return;
        }

        DB::transaction(function () use ($venue, $admin, $reason): void {
            $venue->update([
                'status_before_suspension' => $venue->status->value,
                'status' => VenueStatus::Suspended,
                'suspended_at' => now(),
                'suspension_reason' => $reason,
            ]);

            $this->audit->log($admin, 'venue.suspended', $venue, $reason);

            $venue->bookings()
                ->active()
                ->get()
                ->each(fn ($booking) => CancelBookingJob::dispatch(
                    $booking->id,
                    $reason,
                    RefundTrigger::AdminSuspension,
                    CancelledBy::Admin,
                ));

            $this->notifications->send(
                $venue->owner,
                'Venue disuspend',
                'Venue '.$venue->name.' telah disuspend. Alasan: '.$reason,
                route('owner.venues.show', $venue),
                'Lihat Venue',
                'error',
                ['venue_id' => $venue->id],
            );
        });
    }

    public function activateVenue(Venue $venue, User $admin): void
    {
        $previousStatus = $venue->status_before_suspension !== null
            ? VenueStatus::from($venue->status_before_suspension)
            : VenueStatus::Published;

        DB::transaction(function () use ($venue, $admin, $previousStatus): void {
            $venue->update([
                'status' => $previousStatus,
                'suspended_at' => null,
                'suspension_reason' => null,
                'status_before_suspension' => null,
            ]);

            $this->audit->log($admin, 'venue.activated', $venue, 'Venue diaktifkan kembali.');

            $this->notifications->send(
                $venue->owner,
                'Venue diaktifkan kembali',
                'Venue '.$venue->name.' telah diaktifkan kembali oleh Admin.',
                route('owner.venues.show', $venue),
                'Lihat Venue',
                'success',
                ['venue_id' => $venue->id],
            );
        });
    }

    public function suspendUser(User $user, User $admin, string $reason): void
    {
        DB::transaction(function () use ($user, $admin, $reason): void {
            $user->update([
                'suspended_at' => now(),
                'suspension_reason' => $reason,
            ]);

            $this->audit->log($admin, 'user.suspended', $user, $reason);

            if ($user->isOwner()) {
                $user->venues()->get()->each(fn (Venue $venue) => $this->suspendVenue($venue, $admin, $reason));
            }

            if ($user->isUser()) {
                $user->bookings()
                    ->active()
                    ->get()
                    ->each(fn ($booking) => CancelBookingJob::dispatch(
                        $booking->id,
                        $reason,
                        RefundTrigger::AdminSuspension,
                        CancelledBy::Admin,
                    ));
            }

            $this->notifications->send(
                $user,
                'Akun disuspend',
                'Akun Anda telah disuspend. Alasan: '.$reason,
                null,
                null,
                'error',
                ['user_id' => $user->id],
            );
        });
    }

    public function activateUser(User $user, User $admin): void
    {
        DB::transaction(function () use ($user, $admin): void {
            $user->update([
                'suspended_at' => null,
                'suspension_reason' => null,
            ]);

            $this->audit->log($admin, 'user.activated', $user, 'Akun diaktifkan kembali.');

            $this->notifications->send(
                $user,
                'Akun diaktifkan kembali',
                'Akun Anda telah diaktifkan kembali oleh Admin.',
                null,
                null,
                'success',
                ['user_id' => $user->id],
            );
        });
    }
}
