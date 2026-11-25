<?php

namespace App\Policies;

use App\Enums\CarListingStatus;
use App\Enums\ListingPaymentStatus;
use App\Enums\ListingType;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\User;

class CarListingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user !== null;
    }

    public function view(User $user, CarListing $carListing): bool
    {
        return $carListing->isOwnedBy($user);
    }

    public function createBidding(User $user, ?CarListing $carListing = null): bool
    {
        return $user->isCustomer();
    }

    public function createAdvertisement(User $user, ?CarListing $carListing = null): bool
    {
        return $user->isCustomer() || $user->isApprovedDealer();
    }

    public function createForCar(User $user, Car $car, ListingType $type): bool
    {
        if (! $car->owner->is($user)) {
            return false;
        }

        return match ($type) {
            ListingType::Bidding => $this->createBidding($user),
            ListingType::Advertisement => $this->createAdvertisement($user),
        };
    }

    public function close(User $user, CarListing $carListing): bool
    {
        return $carListing->isOwnedBy($user)
            && $carListing->listing_type === ListingType::Bidding;
    }

    public function viewReceivedBids(User $user, CarListing $carListing): bool
    {
        return $carListing->isOwnedBy($user) && $carListing->isBiddingListing();
    }

    public function viewReceivedOffers(User $user, CarListing $carListing): bool
    {
        return $carListing->isOwnedBy($user)
            && $carListing->isAdvertisementListing()
            && $carListing->allow_dealer_offers;
    }

    public function submitPayment(User $user, CarListing $carListing): bool
    {
        if (! $carListing->isOwnedBy($user)) {
            return false;
        }

        if ($carListing->listing_type !== ListingType::Advertisement) {
            return false;
        }

        if ($carListing->status !== CarListingStatus::PendingPayment) {
            return false;
        }

        if ($user->isDealer() && ! $user->isApprovedDealer()) {
            return false;
        }

        if (! $this->createAdvertisement($user)) {
            return false;
        }

        if ($carListing->payments()->where('status', ListingPaymentStatus::Verified)->exists()) {
            return false;
        }

        if ($carListing->payments()->where('status', ListingPaymentStatus::Pending)->exists()) {
            return false;
        }

        return true;
    }
}