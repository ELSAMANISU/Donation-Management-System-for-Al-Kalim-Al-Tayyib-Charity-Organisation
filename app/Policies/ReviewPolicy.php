<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && ! $user->must_change_password;
    }

    public function update(User $user, Review $review): bool
    {
        return $this->create($user) && $review->user_id === $user->id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $this->update($user, $review);
    }

    public function moderate(User $user): bool
    {
        return $this->create($user) && $user->hasAnyRole([UserRole::Admin, UserRole::SuperAdmin]);
    }
}
