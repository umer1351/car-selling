<?php

namespace App\Services;

use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Models\CarListing;
use Illuminate\Support\Facades\DB;

class AdvertisementListingExpiryService
{
    public function syncListingIfExpired(CarListing $listing): CarListing
    {
        if ($listing->listing_type !== ListingType::Advertisement) {
            return $listing;
        }

        if ($listing->status !== CarListingStatus::Active) {
            return $listing;
        }

        if ($listing->ends_at === null || ! $listing->ends_at->isPast()) {
            return $listing;
        }

        $listing->forceFill(['status' => CarListingStatus::Expired])->save();

        return $listing->fresh();
    }

    public function expireDueAdvertisements(): int
    {
        return DB::transaction(function () {
            $ids = CarListing::query()
                ->where('listing_type', ListingType::Advertisement)
                ->where('status', CarListingStatus::Active)
                ->whereNotNull('ends_at')
                ->where('ends_at', '<=', now())
                ->lockForUpdate()
                ->pluck('id');

            if ($ids->isEmpty()) {
                return 0;
            }

            return CarListing::query()
                ->whereIn('id', $ids)
                ->update(['status' => CarListingStatus::Expired]);
        });
    }
}