<?php

namespace App\Policies;

use App\Enums\ListingOfferStatus;
use App\Models\ListingOffer;
use App\Models\User;

class ListingOfferPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isApprovedDealer();
    }

    public function view(User $user, ListingOffer $listingOffer): bool
    {
        $listingOffer->loadMissing('listing.car.owner');

        return $listingOffer->isOwnedByDealer($user)
            || $listingOffer->listing->isOwnedBy($user);
    }

    public function create(User $user): bool
    {
        return $user->isApprovedDealer() && $user->hasVerifiedEmail();
    }

    public function update(User $user, ListingOffer $listingOffer): bool
    {
        return $listingOffer->isOwnedByDealer($user)
            && $listingOffer->status === ListingOfferStatus::Pending;
    }

    public function withdraw(User $user, ListingOffer $listingOffer): bool
    {
        return $listingOffer->isOwnedByDealer($user)
            && $listingOffer->status === ListingOfferStatus::Pending;
    }

    public function accept(User $user, ListingOffer $listingOffer): bool
    {
        $listingOffer->loadMissing('listing');

        return $listingOffer->listing->isOwnedBy($user)
            && $listingOffer->listing->isAdvertisementListing()
            && $listingOffer->listing->allow_dealer_offers
            && $listingOffer->status === ListingOfferStatus::Pending;
    }

    public function reject(User $user, ListingOffer $listingOffer): bool
    {
        $listingOffer->loadMissing('listing');

        return $listingOffer->listing->isOwnedBy($user)
            && $listingOffer->listing->isAdvertisementListing()
            && $listingOffer->status === ListingOfferStatus::Pending;
    }
}