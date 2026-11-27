<?php

namespace App\Policies;

use App\Models\Field;
use App\Models\User;

class FieldPolicy
{
    public function view(User $user, Field $field): bool
    {
        return $user->isAdmin() || $field->venue->owner_id === $user->id;
    }

    public function update(User $user, Field $field): bool
    {
        return $user->isAdmin() || $field->venue->owner_id === $user->id;
    }

    public function delete(User $user, Field $field): bool
    {
        return $user->isAdmin() || $field->venue->owner_id === $user->id;
    }
}
