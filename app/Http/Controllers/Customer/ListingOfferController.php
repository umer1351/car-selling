<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CarListing;
use App\Models\ListingOffer;
use App\Services\AdvertisementListingExpiryService;
use App\Services\ListingOfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ListingOfferController extends Controller
{
    public function __construct(
        private readonly ListingOfferService $offerService,
        private readonly AdvertisementListingExpiryService $expiryService,
    ) {}

    public function index(CarListing $carListing): View
    {
        $this->authorize('viewReceivedOffers', $carListing);

        $carListing = $this->expiryService->syncListingIfExpired($carListing);
        $carListing->load(['car.maker', 'car.model', 'car.primaryImage', 'car.city']);

        $offers = $carListing->offers()
            ->with(['dealer.dealerProfile'])
            ->orderByDesc('amount')
            ->paginate(20);

        return view('customer.listings.offers', compact('carListing', 'offers'));
    }

    public function accept(CarListing $carListing, ListingOffer $listingOffer): RedirectResponse
    {
        $this->authorize('accept', $listingOffer);
        abort_unless($listingOffer->car_listing_id === $carListing->id, 404);

        $this->offerService->acceptOffer(auth()->user(), $listingOffer);

        return redirect()
            ->route('listings.offers.index', $carListing)
            ->with('success', 'Offer accepted. Your advertisement remains active.');
    }

    public function reject(CarListing $carListing, ListingOffer $listingOffer): RedirectResponse
    {
        $this->authorize('reject', $listingOffer);
        abort_unless($listingOffer->car_listing_id === $carListing->id, 404);

        $this->offerService->rejectOffer(auth()->user(), $listingOffer);

        return back()->with('success', 'Offer rejected.');
    }
}