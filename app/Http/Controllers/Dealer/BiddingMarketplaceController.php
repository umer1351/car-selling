<?php

namespace App\Http\Controllers\Dealer;

use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Http\Controllers\Controller;
use App\Models\CarListing;
use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BiddingMarketplaceController extends Controller
{
    public function __construct(
        private readonly MarketplaceService $marketplace
    ) {}

    public function index(Request $request): View
    {
        $listings = $this->marketplace
            ->dealerBiddingMarketplaceQuery(auth()->id())
            ->when($request->filled('maker_id'), fn ($q) => $q->whereHas(
                'car',
                fn ($c) => $c->where('maker_id', $request->integer('maker_id'))
            ))
            ->with([
                'car.owner',
                'car.maker',
                'car.model',
                'car.primaryImage',
                'car.city',
                'bids' => fn ($q) => $q->where('dealer_id', auth()->id()),
            ])
            ->withCount('bids')
            ->when(
                $request->string('sort')->toString() === 'ending_soon',
                fn ($q) => $q->orderBy('ends_at'),
                fn ($q) => $q->latest('published_at')
            )
            ->paginate(12)
            ->withQueryString();

        return view('dealer.bidding.index', compact('listings'));
    }

    public function show(CarListing $carListing): View
    {
        abort_unless($carListing->isBiddingListing(), 404);

        $carListing->load(['car.maker', 'car.model', 'car.primaryImage', 'car.owner', 'car.city']);

        abort_unless($carListing->car->owner?->isCustomer(), 404);

        $myBid = $carListing->bids()
            ->where('dealer_id', auth()->id())
            ->first();

        return view('dealer.bidding.show', [
            'listing' => $carListing,
            'myBid' => $myBid,
            'acceptsBids' => $carListing->acceptsBids(),
        ]);
    }
}