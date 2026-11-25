<?php

namespace App\Services;

use App\Enums\CarListingStatus;
use App\Enums\ListingOfferStatus;
use App\Enums\ListingType;
use App\Models\CarListing;
use App\Models\ListingOffer;
use App\Models\User;
use App\Notifications\AdvertisementOfferAccepted;
use App\Notifications\AdvertisementOfferRejected;
use App\Notifications\AdvertisementOfferSubmitted;
use App\Notifications\AdvertisementOfferWithdrawn;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ListingOfferService
{
    public function assertApprovedDealer(User $dealer): void
    {
        if (! $dealer->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'dealer' => ['Your email must be verified before submitting offers.'],
            ]);
        }

        if (! $dealer->isApprovedDealer()) {
            throw ValidationException::withMessages([
                'dealer' => ['Only approved dealers can submit offers.'],
            ]);
        }
    }

    public function assertListingAcceptsOffers(CarListing $listing): void
    {
        $listing->loadMissing('car.owner');

        if ($listing->listing_type !== ListingType::Advertisement) {
            throw ValidationException::withMessages([
                'listing' => ['Offers are only allowed on advertisement listings.'],
            ]);
        }

        if (! $listing->allow_dealer_offers) {
            throw ValidationException::withMessages([
                'listing' => ['This advertisement does not accept dealer offers.'],
            ]);
        }

        if ($listing->status !== CarListingStatus::Active) {
            throw ValidationException::withMessages([
                'listing' => ['This advertisement is not active.'],
            ]);
        }

        if ($listing->hasExpired()) {
            throw ValidationException::withMessages([
                'listing' => ['This advertisement has expired.'],
            ]);
        }
    }

    public function assertDealerNotOwner(User $dealer, CarListing $listing): void
    {
        if ($listing->car->owner->is($dealer)) {
            throw ValidationException::withMessages([
                'listing' => ['You cannot offer on your own vehicle.'],
            ]);
        }
    }

    public function assertPositiveAmount(int $amount): void
    {
        if ($amount < 1) {
            throw ValidationException::withMessages([
                'amount' => ['Offer amount must be a positive integer.'],
            ]);
        }
    }

    public function submitOffer(User $dealer, CarListing $listing, int $amount, ?string $message): ListingOffer
    {
        $this->assertApprovedDealer($dealer);
        $this->assertListingAcceptsOffers($listing);
        $this->assertDealerNotOwner($dealer, $listing);
        $this->assertPositiveAmount($amount);

        try {
            $offer = DB::transaction(function () use ($dealer, $listing, $amount, $message) {
                $lockedListing = CarListing::query()->lockForUpdate()->findOrFail($listing->id);
                $this->assertListingAcceptsOffers($lockedListing);

                if ($lockedListing->offers()->where('dealer_id', $dealer->id)->exists()) {
                    throw ValidationException::withMessages([
                        'dealer' => ['You already have an offer on this listing. Update or withdraw it first.'],
                    ]);
                }

                $offer = new ListingOffer([
                    'amount' => $amount,
                    'message' => $message,
                ]);
                $offer->car_listing_id = $lockedListing->id;
                $offer->dealer_id = $dealer->id;
                $offer->status = ListingOfferStatus::Pending;
                $offer->save();

                return $offer->fresh(['listing.car.owner', 'listing.car.maker', 'listing.car.model', 'dealer.dealerProfile']);
            });

            $offer->listing->car->owner->notify(new AdvertisementOfferSubmitted($offer));

            return $offer;
        } catch (QueryException $exception) {
            if (str_contains($exception->getMessage(), 'UNIQUE constraint failed')) {
                throw ValidationException::withMessages([
                    'dealer' => ['You already have an offer on this listing.'],
                ]);
            }

            throw $exception;
        }
    }

    public function updateOffer(User $dealer, ListingOffer $offer, int $amount, ?string $message): ListingOffer
    {
        if (! $offer->isOwnedByDealer($dealer)) {
            abort(403);
        }

        if ($offer->status !== ListingOfferStatus::Pending) {
            throw ValidationException::withMessages([
                'offer' => ['Only pending offers can be updated.'],
            ]);
        }

        $this->assertPositiveAmount($amount);

        $offer->loadMissing('listing.car');
        $this->assertListingAcceptsOffers($offer->listing);

        return DB::transaction(function () use ($offer, $amount, $message) {
            $offer = ListingOffer::query()->lockForUpdate()->findOrFail($offer->id);

            if ($offer->status !== ListingOfferStatus::Pending) {
                throw ValidationException::withMessages([
                    'offer' => ['Only pending offers can be updated.'],
                ]);
            }

            $offer->update([
                'amount' => $amount,
                'message' => $message,
            ]);

            return $offer->fresh(['listing.car.maker', 'listing.car.model', 'dealer.dealerProfile']);
        });
    }

    public function withdrawOffer(User $dealer, ListingOffer $offer): ListingOffer
    {
        if (! $offer->isOwnedByDealer($dealer)) {
            abort(403);
        }

        return DB::transaction(function () use ($dealer, $offer) {
            $offer = ListingOffer::query()->lockForUpdate()->findOrFail($offer->id);

            if ($offer->status !== ListingOfferStatus::Pending) {
                throw ValidationException::withMessages([
                    'offer' => ['Only pending offers can be withdrawn.'],
                ]);
            }

            $offer->forceFill(['status' => ListingOfferStatus::Withdrawn])->save();
            $offer = $offer->fresh(['listing.car.owner', 'dealer.dealerProfile']);

            $offer->listing->car->owner->notify(new AdvertisementOfferWithdrawn($offer));

            return $offer;
        });
    }

    public function rejectOffer(User $customer, ListingOffer $offer): ListingOffer
    {
        $offer->loadMissing('listing.car.owner');

        if (! $offer->listing->isOwnedBy($customer)) {
            abort(403);
        }

        return DB::transaction(function () use ($offer) {
            $offer = ListingOffer::query()->lockForUpdate()->findOrFail($offer->id);

            if ($offer->status !== ListingOfferStatus::Pending) {
                throw ValidationException::withMessages([
                    'offer' => ['Only pending offers can be rejected.'],
                ]);
            }

            $offer->forceFill(['status' => ListingOfferStatus::Rejected])->save();
            $offer = $offer->fresh(['dealer.dealerProfile', 'listing.car.maker', 'listing.car.model']);

            $offer->dealer->notify(new AdvertisementOfferRejected($offer));

            return $offer;
        });
    }

    public function acceptOffer(User $customer, ListingOffer $offer): ListingOffer
    {
        $offer->loadMissing('listing.car.owner');

        if (! $offer->listing->isOwnedBy($customer)) {
            abort(403);
        }

        return DB::transaction(function () use ($offer, $customer) {
            $listing = CarListing::query()->lockForUpdate()->findOrFail($offer->car_listing_id);
            $lockedOffer = ListingOffer::query()->lockForUpdate()->findOrFail($offer->id);

            if (! $listing->isOwnedBy($customer)) {
                abort(403);
            }

            if ($listing->listing_type !== ListingType::Advertisement) {
                throw ValidationException::withMessages([
                    'listing' => ['Only advertisement listings accept dealer offer acceptance.'],
                ]);
            }

            if (! $listing->allow_dealer_offers) {
                throw ValidationException::withMessages([
                    'listing' => ['Dealer offers are disabled for this advertisement.'],
                ]);
            }

            if ($listing->status !== CarListingStatus::Active) {
                throw ValidationException::withMessages([
                    'listing' => ['This advertisement is no longer active.'],
                ]);
            }

            if ($lockedOffer->car_listing_id !== $listing->id) {
                throw ValidationException::withMessages([
                    'offer' => ['This offer does not belong to the listing.'],
                ]);
            }

            if ($lockedOffer->status !== ListingOfferStatus::Pending) {
                throw ValidationException::withMessages([
                    'offer' => ['Only pending offers can be accepted.'],
                ]);
            }

            if ($listing->offers()->where('status', ListingOfferStatus::Accepted)->exists()) {
                throw ValidationException::withMessages([
                    'listing' => ['An offer has already been accepted on this listing.'],
                ]);
            }

            $lockedOffer->forceFill(['status' => ListingOfferStatus::Accepted])->save();

            ListingOffer::query()
                ->where('car_listing_id', $listing->id)
                ->where('id', '!=', $lockedOffer->id)
                ->where('status', ListingOfferStatus::Pending)
                ->lockForUpdate()
                ->get()
                ->each(function (ListingOffer $otherOffer) {
                    $otherOffer->forceFill(['status' => ListingOfferStatus::Rejected])->save();
                    $otherOffer->dealer->notify(new AdvertisementOfferRejected($otherOffer->fresh()));
                });

            $lockedOffer = $lockedOffer->fresh(['dealer.dealerProfile', 'listing.car.maker', 'listing.car.model']);
            $lockedOffer->dealer->notify(new AdvertisementOfferAccepted($lockedOffer));

            return $lockedOffer;
        });
    }
}