<?php

namespace App\Http\Controllers;

use App\Enums\ListingType;
use App\Models\Car;
use App\Services\MarketplaceService;

class HomeController extends Controller
{
    public function __construct(
        private readonly MarketplaceService $marketplace
    ) {}

    public function index()
    {
        $listings = $this->marketplace->publicAdvertisementQuery()
            ->with(['car.owner', 'car.primaryImage', 'car.model', 'car.city', 'car.maker', 'car.carType', 'car.fuelType'])
            ->latest('published_at')
            ->paginate(10);

        $legacyCars = Car::query()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereDoesntHave('listings', fn ($q) => $q->where('listing_type', ListingType::Advertisement))
            ->with('owner', 'primaryImage', 'model', 'city', 'maker', 'carType', 'fuelType')
            ->latest('published_at')
            ->limit(5)
            ->get();

        return view('home.index', [
            'listings' => $listings,
            'legacyCars' => $legacyCars,
        ]);
    }
}
