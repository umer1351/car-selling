<?php

namespace App\Services;

use App\Enums\CarBidStatus;
use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Models\CarBid;
use App\Models\CarListing;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class CarBiddingService
{
    public function assertApprovedDealer(User $dealer): void
    {
        if (! $dealer->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'dealer' => ['Your email must be verified before bidding.'],
            ]);
        }

        if (! $dealer->isApprovedDealer()) {
            throw ValidationException::withMessages([
                'dealer' => ['Only approved dealers can place bids.'],
            ]);
        }
    }

    public function assertListingAcceptsBids(CarListing $listing): void
    {
        $listing->loadMissing('car.owner');

        if ($listing->listing_type !== ListingType::Bidding) {
            throw ValidationException::withMessages([
                'listing' => ['Bids are only allowed on bidding listings.'],
            ]);
        }

        if ($listing->status !== CarListingStatus::Active) {
            throw ValidationException::withMessages([
                'listing' => ['This bidding listing is not active.'],
            ]);
        }

        if ($listing->hasExpired()) {
            throw ValidationException::withMessages([
                'listing' => ['This bidding listing has expired.'],
            ]);
        }

        if (! $listing->car->owner?->isCustomer()) {
            throw ValidationException::withMessages([
                'listing' => ['Bids are only allowed on cars posted by end users.'],
            ]);
        }
    }

    public function assertDealerNotOwner(User $dealer, CarListing $listing): void
    {
        if ($listing->car->owner->is($dealer)) {
            throw ValidationException::withMessages([
                'listing' => ['You cannot bid on your own vehicle.'],
            ]);
        }
    }

    public function assertPositiveAmount(int $amount): void
    {
        if ($amount < 1) {
            throw ValidationException::withMessages([
                'amount' => ['Bid amount must be a positive integer.'],
            ]);
        }
    }

    public function submitBid(User $dealer, CarListing $listing, int $amount, ?string $message): CarBid
    {
        $this->assertApprovedDealer($dealer);
        $this->assertListingAcceptsBids($listing);
        $this->assertDealerNotOwner($dealer, $listing);
        $this->assertPositiveAmount($amount);

        try {
            return DB::transaction(function () use ($dealer, $listing, $amount, $message) {
                $lockedListing = CarListing::query()->lockForUpdate()->findOrFail($listing->id);
                $this->assertListingAcceptsBids($lockedListing);

                if ($lockedListing->bids()->where('dealer_id', $dealer->id)->exists()) {
                    throw ValidationException::withMessages([
                        'dealer' => ['You already have an offer on this listing. Update or withdraw it first.'],
                    ]);
                }

                $bid = new CarBid([
                    'amount' => $amount,
                    'message' => $message,
                ]);
                $bid->car_listing_id = $lockedListing->id;
                $bid->dealer_id = $dealer->id;
                $bid->status = CarBidStatus::Pending;
                $bid->save();

                return $bid->fresh(['listing.car.maker', 'listing.car.model', 'dealer.dealerProfile']);
            });
        } catch (QueryException $exception) {
            if (str_contains($exception->getMessage(), 'UNIQUE constraint failed')) {
                throw ValidationException::withMessages([
                    'dealer' => ['You already have an offer on this listing.'],
                ]);
            }

            throw $exception;
        }
    }

    public function updateBid(User $dealer, CarBid $bid, int $amount, ?string $message): CarBid
    {
        if (! $bid->isOwnedByDealer($dealer)) {
            abort(403);
        }

        if ($bid->status !== CarBidStatus::Pending) {
            throw ValidationException::withMessages([
                'bid' => ['Only pending offers can be updated.'],
            ]);
        }

        $this->assertPositiveAmount($amount);

        $bid->loadMissing('listing.car');
        $this->assertListingAcceptsBids($bid->listing);

        return DB::transaction(function () use ($bid, $amount, $message) {
            $bid = CarBid::query()->lockForUpdate()->findOrFail($bid->id);

            if ($bid->status !== CarBidStatus::Pending) {
                throw ValidationException::withMessages([
                    'bid' => ['Only pending offers can be updated.'],
                ]);
            }

            $bid->update([
                'amount' => $amount,
                'message' => $message,
            ]);

            return $bid->fresh(['listing.car.maker', 'listing.car.model', 'dealer.dealerProfile']);
        });
    }

    public function withdrawBid(User $dealer, CarBid $bid): CarBid
    {
        if (! $bid->isOwnedByDealer($dealer)) {
            abort(403);
        }

        return DB::transaction(function () use ($bid) {
            $bid = CarBid::query()->lockForUpdate()->findOrFail($bid->id);

            if ($bid->status !== CarBidStatus::Pending) {
                throw ValidationException::withMessages([
                    'bid' => ['Only pending offers can be withdrawn.'],
                ]);
            }

            $bid->forceFill(['status' => CarBidStatus::Withdrawn])->save();

            return $bid->fresh();
        });
    }

    public function rejectBid(User $customer, CarBid $bid): CarBid
    {
        $bid->loadMissing('listing.car.owner');

        if (! $bid->listing->isOwnedBy($customer)) {
            abort(403);
        }

        return DB::transaction(function () use ($bid) {
            $bid = CarBid::query()->lockForUpdate()->findOrFail($bid->id);

            if ($bid->status !== CarBidStatus::Pending) {
                throw ValidationException::withMessages([
                    'bid' => ['Only pending offers can be rejected.'],
                ]);
            }

            $bid->forceFill(['status' => CarBidStatus::Rejected])->save();

            return $bid->fresh(['dealer.dealerProfile']);
        });
    }

    public function acceptBid(User $customer, CarBid $bid): CarBid
    {
        $bid->loadMissing('listing.car.owner');

        if (! $bid->listing->isOwnedBy($customer)) {
            abort(403);
        }

        return DB::transaction(function () use ($bid, $customer) {
            $listing = CarListing::query()->lockForUpdate()->findOrFail($bid->car_listing_id);
            $lockedBid = CarBid::query()->lockForUpdate()->findOrFail($bid->id);

            if (! $listing->isOwnedBy($customer)) {
                abort(403);
            }

            if ($listing->listing_type !== ListingType::Bidding) {
                throw ValidationException::withMessages([
                    'listing' => ['Only bidding listings accept offer acceptance.'],
                ]);
            }

            if ($listing->status !== CarListingStatus::Active) {
                throw ValidationException::withMessages([
                    'listing' => ['This listing is no longer accepting offers.'],
                ]);
            }

            if ($listing->hasExpired()) {
                throw ValidationException::withMessages([
                    'listing' => ['This listing has expired.'],
                ]);
            }

            if ($lockedBid->car_listing_id !== $listing->id) {
                throw ValidationException::withMessages([
                    'bid' => ['This offer does not belong to the listing.'],
                ]);
            }

            if ($lockedBid->status !== CarBidStatus::Pending) {
                throw ValidationException::withMessages([
                    'bid' => ['Only pending offers can be accepted.'],
                ]);
            }

            if ($listing->bids()->where('status', CarBidStatus::Accepted)->exists()) {
                throw ValidationException::withMessages([
                    'listing' => ['An offer has already been accepted on this listing.'],
                ]);
            }

            $lockedBid->forceFill(['status' => CarBidStatus::Accepted])->save();

            CarBid::query()
                ->where('car_listing_id', $listing->id)
                ->where('id', '!=', $lockedBid->id)
                ->where('status', CarBidStatus::Pending)
                ->lockForUpdate()
                ->get()
                ->each(function (CarBid $otherBid) {
                    $otherBid->forceFill(['status' => CarBidStatus::Rejected])->save();
                });

            $listing->forceFill([
                'status' => CarListingStatus::Closed,
                'closed_at' => now(),
            ])->save();

            return $lockedBid->fresh(['listing', 'dealer.dealerProfile']);
        });
    }

    public function rejectPendingBidsForListing(CarListing $listing): void
    {
        CarBid::query()
            ->where('car_listing_id', $listing->id)
            ->where('status', CarBidStatus::Pending)
            ->update(['status' => CarBidStatus::Rejected->value]);
    }
}