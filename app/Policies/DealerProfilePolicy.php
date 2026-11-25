<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\DealerProfile;
use App\Models\User;

class DealerProfilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, DealerProfile $dealerProfile): bool
    {
        return $user->isAdmin() || $dealerProfile->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isCustomer() && ! $user->dealerProfile()->exists();
    }

    public function update(User $user, DealerProfile $dealerProfile): bool
    {
        return $dealerProfile->user_id === $user->id;
    }

    public function moderate(User $user): bool
    {
        return $user->isAdmin();
    }

    public function updateVerification(User $user, DealerProfile $dealerProfile): bool
    {
        return $user->isAdmin();
    }
}