<?php

namespace App\Services;

use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Enums\UserRole;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CarListingService
{
    public function __construct(
        private readonly CarBiddingService $biddingService
    ) {}
    public function assertCanCreateBidding(User $user): void
    {
        if ($user->role !== UserRole::Customer) {
            throw ValidationException::withMessages([
                'listing_type' => ['Only customers can create bidding listings.'],
            ]);
        }
    }

    public function assertCanCreateAdvertisement(User $user): void
    {
        if ($user->isApprovedDealer()) {
            return;
        }

        if ($user->isCustomer()) {
            return;
        }

        if ($user->isDealer() && ! $user->isApprovedDealer()) {
            throw ValidationException::withMessages([
                'listing_type' => ['Pending dealers cannot create advertisement listings.'],
            ]);
        }

        throw ValidationException::withMessages([
            'listing_type' => ['You are not allowed to create advertisement listings.'],
        ]);
    }

    public function assertCarOwnedBy(User $user, Car $car): void
    {
        if (! $car->owner->is($user)) {
            throw ValidationException::withMessages([
                'car_id' => ['You can only create listings for your own cars.'],
            ]);
        }
    }

    public function assertNoOpenListingOfType(Car $car, ListingType $type): void
    {
        $exists = $car->listings()
            ->where('listing_type', $type)
            ->open()
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'car_id' => ['This car already has an open '.$type->label().' listing.'],
            ]);
        }
    }

    public function createBiddingListing(User $user, Car $car, Carbon $endsAt): CarListing
    {
        $this->assertCanCreateBidding($user);
        $this->assertCarOwnedBy($user, $car);
        $this->assertNoOpenListingOfType($car, ListingType::Bidding);

        if ($endsAt->isPast()) {
            throw ValidationException::withMessages([
                'ends_at' => ['The bidding closing date must be in the future.'],
            ]);
        }

        return DB::transaction(function () use ($car, $endsAt) {
            $listing = new CarListing([
                'allow_dealer_offers' => false,
                'starts_at' => now(),
                'ends_at' => $endsAt,
            ]);
            $listing->car_id = $car->id;
            $listing->listing_type = ListingType::Bidding;
            $listing->status = CarListingStatus::Active;
            $listing->published_at = now();
            $listing->save();

            return $listing->fresh(['car.maker', 'car.model']);
        });
    }

    public function createAdvertisementListing(User $user, Car $car, bool $allowDealerOffers): CarListing
    {
        $this->assertCanCreateAdvertisement($user);
        $this->assertCarOwnedBy($user, $car);
        $this->assertNoOpenListingOfType($car, ListingType::Advertisement);

        if ($allowDealerOffers && ! $user->isCustomer()) {
            throw ValidationException::withMessages([
                'allow_dealer_offers' => ['Only customer advertisements can enable dealer offers.'],
            ]);
        }

        return DB::transaction(function () use ($car, $allowDealerOffers, $user) {
            $listing = new CarListing([
                'allow_dealer_offers' => $user->isCustomer() && $allowDealerOffers,
            ]);
            $listing->car_id = $car->id;
            $listing->listing_type = ListingType::Advertisement;
            $listing->status = CarListingStatus::PendingPayment;
            $listing->published_at = null;
            $listing->save();

            return $listing->fresh(['car.maker', 'car.model']);
        });
    }

    public function closeBiddingListing(User $user, CarListing $listing): CarListing
    {
        if (! $listing->isOwnedBy($user)) {
            abort(403);
        }

        if ($listing->listing_type !== ListingType::Bidding) {
            throw ValidationException::withMessages([
                'listing' => ['Only bidding listings can be closed from this action.'],
            ]);
        }

        if ($listing->status !== CarListingStatus::Active) {
            throw ValidationException::withMessages([
                'listing' => ['Only active bidding listings can be closed.'],
            ]);
        }

        return DB::transaction(function () use ($listing) {
            $listing = CarListing::query()->lockForUpdate()->findOrFail($listing->id);

            $listing->forceFill([
                'status' => CarListingStatus::Closed,
                'closed_at' => now(),
            ])->save();

            $this->biddingService->rejectPendingBidsForListing($listing);

            return $listing->fresh(['car.maker', 'car.model']);
        });
    }
}