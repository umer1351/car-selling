<?php

namespace App\Policies;

use App\Enums\CarBidStatus;
use App\Models\CarBid;
use App\Models\User;

class CarBidPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApprovedDealer() || $user->isCustomer();
    }

    public function view(User $user, CarBid $carBid): bool
    {
        $carBid->loadMissing('listing.car.owner');

        return $carBid->isOwnedByDealer($user)
            || $carBid->listing->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return $user->isApprovedDealer();
    }

    public function update(User $user, CarBid $carBid): bool
    {
        return $carBid->isOwnedByDealer($user)
            && $carBid->status === CarBidStatus::Pending;
    }

    public function withdraw(User $user, CarBid $carBid): bool
    {
        return $carBid->isOwnedByDealer($user)
            && $carBid->status === CarBidStatus::Pending;
    }

    public function accept(User $user, CarBid $carBid): bool
    {
        $carBid->loadMissing('listing');

        return $carBid->listing->isOwnedBy($user)
            && $carBid->status === CarBidStatus::Pending;
    }

    public function reject(User $user, CarBid $carBid): bool
    {
        $carBid->loadMissing('listing');

        return $carBid->listing->isOwnedBy($user)
            && $carBid->status === CarBidStatus::Pending;
    }

}