<?php

namespace App\Policies;

use App\Models\AdvertisementPackage;
use App\Models\User;

class AdvertisementPackagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, AdvertisementPackage $package): bool
    {
        return $user->isAdmin();
    }
}