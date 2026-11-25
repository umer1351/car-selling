<?php

namespace App\Http\Controllers\Dealer;

use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Http\Controllers\Controller;
use App\Models\CarListing;
use App\Services\AdvertisementListingExpiryService;
use Illuminate\View\View;

class AdvertisementOffersMarketplaceController extends Controller
{
    public function __construct(
        private readonly AdvertisementListingExpiryService $expiryService
    ) {}

    public function index(): View
    {
        $listings = CarListing::query()
            ->where('listing_type', ListingType::Advertisement)
            ->where('status', CarListingStatus::Active)
            ->where('allow_dealer_offers', true)
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->whereHas('car', fn ($q) => $q->where('user_id', '!=', auth()->id()))
            ->with([
                'car.maker',
                'car.model',
                'car.primaryImage',
                'car.owner',
                'offers' => fn ($q) => $q->where('dealer_id', auth()->id()),
            ])
            ->latest('published_at')
            ->paginate(12);

        return view('dealer.advertisement-offers.index', compact('listings'));
    }

    public function show(CarListing $carListing): View
    {
        abort_unless($carListing->isAdvertisementListing(), 404);

        $carListing = $this->expiryService->syncListingIfExpired($carListing);
        $carListing->load(['car.maker', 'car.model', 'car.primaryImage', 'car.owner', 'car.city']);

        $myOffer = $carListing->offers()
            ->where('dealer_id', auth()->id())
            ->first();

        return view('dealer.advertisement-offers.show', [
            'listing' => $carListing,
            'myOffer' => $myOffer,
            'acceptsOffers' => $carListing->acceptsDealerOffers(),
        ]);
    }
}