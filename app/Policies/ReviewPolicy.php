<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function reply(User $user, Review $review): bool
    {
        return $user->isOwner()
            && $review->venue->owner_id === $user->id
            && ! $review->hasOwnerReply();
    }

    public function hide(User $user, Review $review): bool
    {
        return $user->isAdmin();
    }
}
