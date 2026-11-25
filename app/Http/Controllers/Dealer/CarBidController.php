<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarBidRequest;
use App\Http\Requests\UpdateCarBidRequest;
use App\Models\CarBid;
use App\Models\CarListing;
use App\Services\CarBiddingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CarBidController extends Controller
{
    public function __construct(
        private readonly CarBiddingService $biddingService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', CarBid::class);

        $bids = CarBid::query()
            ->where('dealer_id', auth()->id())
            ->with(['listing.car.maker', 'listing.car.model', 'listing.car.primaryImage'])
            ->latest()
            ->paginate(15);

        return view('dealer.bidding.my-bids', compact('bids'));
    }

    public function store(StoreCarBidRequest $request, CarListing $carListing): RedirectResponse
    {
        $this->authorize('create', CarBid::class);

        $bid = $this->biddingService->submitBid(
            $request->user(),
            $carListing,
            (int) $request->validated('amount'),
            $request->validated('message')
        );

        return redirect()
            ->route('dealer.bidding.show', $carListing)
            ->with('success', 'Your offer has been submitted.');
    }

    public function edit(CarBid $carBid): View
    {
        $this->authorize('update', $carBid);

        $carBid->load(['listing.car.maker', 'listing.car.model', 'listing.car.primaryImage']);

        return view('dealer.bidding.edit-bid', ['bid' => $carBid]);
    }

    public function update(UpdateCarBidRequest $request, CarBid $carBid): RedirectResponse
    {
        $this->biddingService->updateBid(
            $request->user(),
            $carBid,
            (int) $request->validated('amount'),
            $request->validated('message')
        );

        return redirect()
            ->route('dealer.bidding.my-bids')
            ->with('success', 'Offer updated.');
    }

    public function withdraw(CarBid $carBid): RedirectResponse
    {
        $this->authorize('withdraw', $carBid);

        $this->biddingService->withdrawBid(auth()->user(), $carBid);

        return redirect()
            ->route('dealer.bidding.my-bids')
            ->with('success', 'Offer withdrawn.');
    }
}