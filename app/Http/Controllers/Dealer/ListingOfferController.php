<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreListingOfferRequest;
use App\Http\Requests\UpdateListingOfferRequest;
use App\Models\CarListing;
use App\Models\ListingOffer;
use App\Services\ListingOfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ListingOfferController extends Controller
{
    public function __construct(
        private readonly ListingOfferService $offerService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', ListingOffer::class);

        $offers = ListingOffer::query()
            ->where('dealer_id', auth()->id())
            ->with(['listing.car.maker', 'listing.car.model', 'listing.car.primaryImage'])
            ->latest()
            ->paginate(15);

        return view('dealer.advertisement-offers.my-offers', compact('offers'));
    }

    public function store(StoreListingOfferRequest $request, CarListing $carListing): RedirectResponse
    {
        $this->offerService->submitOffer(
            $request->user(),
            $carListing,
            (int) $request->validated('amount'),
            $request->validated('message')
        );

        return redirect()
            ->route('dealer.advertisement-offers.show', $carListing)
            ->with('success', 'Your offer has been submitted.');
    }

    public function edit(ListingOffer $listingOffer): View
    {
        $this->authorize('update', $listingOffer);

        $listingOffer->load(['listing.car.maker', 'listing.car.model', 'listing.car.primaryImage']);

        return view('dealer.advertisement-offers.edit-offer', ['offer' => $listingOffer]);
    }

    public function update(UpdateListingOfferRequest $request, ListingOffer $listingOffer): RedirectResponse
    {
        $this->offerService->updateOffer(
            $request->user(),
            $listingOffer,
            (int) $request->validated('amount'),
            $request->validated('message')
        );

        return redirect()
            ->route('dealer.advertisement-offers.my-offers')
            ->with('success', 'Offer updated.');
    }

    public function withdraw(ListingOffer $listingOffer): RedirectResponse
    {
        $this->authorize('withdraw', $listingOffer);

        $this->offerService->withdrawOffer(auth()->user(), $listingOffer);

        return redirect()
            ->route('dealer.advertisement-offers.my-offers')
            ->with('success', 'Offer withdrawn.');
    }
}