<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use App\Models\City;
use App\Models\Maker;
use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicMarketplaceController extends Controller
{
    public function __construct(
        private readonly MarketplaceService $marketplace
    ) {}

    public function index(Request $request): View
    {
        $listings = $this->marketplace->paginatePublic($request);
        $makers = Maker::query()->orderBy('name')->get(['id', 'name']);
        $cities = City::query()->orderBy('name')->limit(100)->get(['id', 'name']);

        $dealerView = $request->user()?->isDealer() === true;

        return view('marketplace.index', [
            'listings' => $listings,
            'makers' => $makers,
            'cities' => $cities,
            'type' => $dealerView ? 'bidding' : $request->string('type', 'advertisement')->toString(),
            'dealerView' => $dealerView,
        ]);
    }

    public function show(Request $request, CarListing $carListing): View
    {
        $listing = $this->marketplace->resolvePublicListing($carListing, $request->user());

        abort_if($listing === null, 404);

        return view('marketplace.show', ['listing' => $listing]);
    }
}