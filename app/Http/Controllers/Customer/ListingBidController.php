<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CarBid;
use App\Models\CarListing;
use App\Services\CarBiddingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ListingBidController extends Controller
{
    public function __construct(
        private readonly CarBiddingService $biddingService
    ) {}

    public function index(CarListing $carListing): View
    {
        $this->authorize('viewReceivedBids', $carListing);

        $carListing->load(['car.maker', 'car.model', 'car.primaryImage', 'car.city']);

        $bids = $carListing->bids()
            ->with(['dealer.dealerProfile'])
            ->orderByDesc('amount')
            ->paginate(20);

        return view('customer.listings.bids', compact('carListing', 'bids'));
    }

    public function accept(CarListing $carListing, CarBid $carBid): RedirectResponse
    {
        $this->authorize('accept', $carBid);
        abort_unless($carBid->car_listing_id === $carListing->id, 404);

        $this->biddingService->acceptBid(auth()->user(), $carBid);

        return redirect()
            ->route('listings.bids.index', $carListing)
            ->with('success', 'Offer accepted. Bidding is now closed.');
    }

    public function reject(CarListing $carListing, CarBid $carBid): RedirectResponse
    {
        $this->authorize('reject', $carBid);
        abort_unless($carBid->car_listing_id === $carListing->id, 404);

        $this->biddingService->rejectBid(auth()->user(), $carBid);

        return back()->with('success', 'Offer rejected.');
    }
}