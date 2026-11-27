<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($booking->user_id !== null && $booking->user_id === $user->id) {
            return true;
        }

        return $user->isOwner() && $booking->field->venue->owner_id === $user->id;
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if ($booking->user_id !== $user->id) {
            return false;
        }

        return $booking->canBeCancelledByUser();
    }

    public function review(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            && $booking->isOnline()
            && $booking->isCompleted()
            && ! $booking->hasReview();
    }
}
