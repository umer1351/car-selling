<?php

namespace App\Services;

use App\Enums\CarListingStatus;
use App\Enums\ListingPaymentStatus;
use App\Enums\ListingType;
use App\Enums\DealerVerificationStatus;
use App\Enums\UserRole;
use App\Models\Car;
use App\Models\CarBid;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\ListingOffer;
use App\Models\ListingPayment;
use App\Models\User;
class DashboardService
{
    public function customerSummary(User $user): array
    {
        $listings = CarListing::query()
            ->whereHas('car', fn ($q) => $q->where('user_id', $user->id))
            ->with(['car.maker', 'car.model'])
            ->latest()
            ->get();

        $ads = $listings->where('listing_type', ListingType::Advertisement);
        $bids = $listings->where('listing_type', ListingType::Bidding);

        $pendingPayments = ListingPayment::query()
            ->whereIn('car_listing_id', $ads->pluck('id'))
            ->where('status', ListingPaymentStatus::Pending)
            ->count();

        $receivedBids = CarBid::query()
            ->whereIn('car_listing_id', $bids->pluck('id'))
            ->latest()
            ->limit(10)
            ->with(['dealer.dealerProfile', 'listing.car'])
            ->get();

        $receivedOffers = ListingOffer::query()
            ->whereIn('car_listing_id', $ads->where('allow_dealer_offers', true)->pluck('id'))
            ->latest()
            ->limit(10)
            ->with(['dealer.dealerProfile', 'listing.car'])
            ->get();

        return [
            'cars_count' => Car::query()->where('user_id', $user->id)->count(),
            'active_ads' => $ads->where('status', CarListingStatus::Active)->values(),
            'pending_payment_ads' => $ads->where('status', CarListingStatus::PendingPayment)->values(),
            'bidding_listings' => $bids->values(),
            'pending_payments_count' => $pendingPayments,
            'recent_bids' => $receivedBids,
            'recent_offers' => $receivedOffers,
        ];
    }

    public function dealerSummary(User $user): array
    {
        $profile = $user->dealerProfile;

        return [
            'profile' => $profile?->load('city'),
            'active_ads' => CarListing::query()
                ->whereHas('car', fn ($q) => $q->where('user_id', $user->id))
                ->where('listing_type', ListingType::Advertisement)
                ->where('status', CarListingStatus::Active)
                ->with(['car.maker', 'car.model'])
                ->latest()
                ->get(),
            'pending_payment_ads' => CarListing::query()
                ->whereHas('car', fn ($q) => $q->where('user_id', $user->id))
                ->where('listing_type', ListingType::Advertisement)
                ->where('status', CarListingStatus::PendingPayment)
                ->count(),
            'formal_bids' => CarBid::query()
                ->where('dealer_id', $user->id)
                ->with(['listing.car.maker', 'listing.car.model'])
                ->latest()
                ->paginate(10, pageName: 'bids_page'),
            'ad_offers' => ListingOffer::query()
                ->where('dealer_id', $user->id)
                ->with(['listing.car.maker', 'listing.car.model'])
                ->latest()
                ->paginate(10, pageName: 'offers_page'),
        ];
    }

    public function adminSummary(): array
    {
        return [
            'users_total' => User::query()->count(),
            'customers' => User::query()->where('role', UserRole::Customer)->count(),
            'dealers' => User::query()->where('role', UserRole::Dealer)->count(),
            'pending_dealers' => DealerProfile::query()->where('verification_status', DealerVerificationStatus::Pending)->count(),
            'cars_total' => Car::query()->count(),
            'active_ads' => CarListing::query()
                ->where('listing_type', ListingType::Advertisement)
                ->where('status', CarListingStatus::Active)
                ->count(),
            'active_bidding' => CarListing::query()
                ->where('listing_type', ListingType::Bidding)
                ->where('status', CarListingStatus::Active)
                ->count(),
            'pending_payments' => ListingPayment::query()->where('status', ListingPaymentStatus::Pending)->count(),
            'verified_payments' => ListingPayment::query()->where('status', ListingPaymentStatus::Verified)->count(),
            'rejected_payments' => ListingPayment::query()->where('status', ListingPaymentStatus::Rejected)->count(),
            'recent_users' => User::query()->latest()->limit(8)->get(),
            'recent_payments' => ListingPayment::query()->with(['payer', 'listing.car'])->latest()->limit(8)->get(),
        ];
    }
}