<?php

namespace App\Http\Controllers;

use App\Enums\ListingType;
use App\Models\Car;
use App\Models\CarListing;
use App\Http\Requests\StoreAdvertisementListingRequest;
use App\Http\Requests\StoreBiddingListingRequest;
use App\Services\AdvertisementListingExpiryService;
use App\Services\CarListingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CarListingController extends Controller
{
    public function __construct(
        private readonly CarListingService $listingService,
        private readonly AdvertisementListingExpiryService $expiryService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', CarListing::class);

        $listings = CarListing::query()
            ->whereHas('car', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['car.maker', 'car.model', 'car.primaryImage'])
            ->latest()
            ->paginate(10);

        return view('listings.index', compact('listings'));
    }

    public function chooseType(): View
    {
        return view('listings.choose-type');
    }

    public function createBidding(): View
    {
        $this->authorize('createBidding', CarListing::class);

        $cars = auth()->user()
            ->cars()
            ->with(['maker', 'model'])
            ->orderByDesc('created_at')
            ->get();

        return view('listings.bidding.create', compact('cars'));
    }

    public function storeBidding(StoreBiddingListingRequest $request): RedirectResponse
    {
        $this->authorize('createBidding', CarListing::class);

        $car = Car::query()->findOrFail($request->validated('car_id'));

        $listing = $this->listingService->createBiddingListing(
            $request->user(),
            $car,
            Carbon::parse($request->validated('ends_at'))
        );

        return redirect()
            ->route('listings.show', $listing)
            ->with('success', 'Bidding listing is now active.');
    }

    public function createAdvertisement(): View
    {
        $this->authorize('createAdvertisement', CarListing::class);

        $cars = auth()->user()
            ->cars()
            ->with(['maker', 'model'])
            ->orderByDesc('created_at')
            ->get();

        $canEnableDealerOffers = auth()->user()->isCustomer();

        return view('listings.advertisement.create', compact('cars', 'canEnableDealerOffers'));
    }

    public function storeAdvertisement(StoreAdvertisementListingRequest $request): RedirectResponse
    {
        $this->authorize('createAdvertisement', CarListing::class);

        $car = Car::query()->findOrFail($request->validated('car_id'));

        $listing = $this->listingService->createAdvertisementListing(
            $request->user(),
            $car,
            (bool) $request->boolean('allow_dealer_offers')
        );

        return redirect()
            ->route('listings.show', $listing)
            ->with('success', 'Advertisement listing saved. Payment is required before it can go live.');
    }

    public function show(CarListing $carListing): View
    {
        $this->authorize('view', $carListing);

        $carListing = $this->expiryService->syncListingIfExpired($carListing);

        $carListing->load([
            'car.maker',
            'car.model',
            'car.primaryImage',
            'car.owner',
            'payments' => fn ($q) => $q->with('package')->latest(),
            'verifiedPayment.package',
        ]);

        return view('listings.show', ['listing' => $carListing]);
    }

    public function close(CarListing $carListing): RedirectResponse
    {
        $this->authorize('close', $carListing);

        $this->listingService->closeBiddingListing(auth()->user(), $carListing);

        return redirect()
            ->route('listings.show', $carListing)
            ->with('success', 'Bidding listing closed.');
    }
}