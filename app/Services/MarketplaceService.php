<?php

namespace App\Services;

use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Enums\UserRole;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class MarketplaceService
{
    public function __construct(
        private readonly AdvertisementListingExpiryService $expiryService
    ) {}

    /**
     * @return Builder<CarListing>
     */
    public function publicAdvertisementQuery(): Builder
    {
        return CarListing::query()
            ->where('listing_type', ListingType::Advertisement)
            ->where('status', CarListingStatus::Active)
            ->whereNotNull('published_at')
            ->where(function (Builder $q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            });
    }

    /**
     * @return Builder<CarListing>
     */
    public function publicBiddingQuery(): Builder
    {
        return CarListing::query()
            ->where('listing_type', ListingType::Bidding)
            ->where('status', CarListingStatus::Active)
            ->whereNotNull('ends_at')
            ->where('ends_at', '>', now())
            ->whereHas('car.owner', fn (Builder $q) => $q->where('role', UserRole::Customer->value));
    }

    /**
     * @return Builder<CarListing>
     */
    public function dealerBiddingMarketplaceQuery(int $dealerUserId): Builder
    {
        return $this->publicBiddingQuery()
            ->whereHas('car', fn (Builder $q) => $q->where('user_id', '!=', $dealerUserId));
    }

  /**
   * @return LengthAwarePaginator<CarListing>
   */
    public function paginatePublic(Request $request): LengthAwarePaginator
    {
        $dealerView = $request->user()?->isDealer() === true;
        $type = $dealerView ? 'bidding' : $request->string('type', 'advertisement')->toString();

        $query = match ($type) {
            'bidding' => $this->publicBiddingQuery(),
            default => $this->publicAdvertisementQuery(),
        };

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $query->with([
            'car.owner',
            'car.maker',
            'car.model',
            'car.city',
            'car.primaryImage',
        ])->withCount($type === 'bidding' ? ['bids'] : ['offers']);

        return $query->paginate(12)->withQueryString();
    }

  /**
   * @param  Builder<CarListing>  $query
   */
    private function applyFilters(Builder $query, Request $request): void
    {
        $query->whereHas('car', function (Builder $car) use ($request) {
            $car->when($request->filled('maker_id'), fn (Builder $q) => $q->where('maker_id', $request->integer('maker_id')));
            $car->when($request->filled('model_id'), fn (Builder $q) => $q->where('model_id', $request->integer('model_id')));
            $car->when($request->filled('city_id'), fn (Builder $q) => $q->where('city_id', $request->integer('city_id')));

            if ($request->filled('price_from')) {
                $car->where('price', '>=', (int) $request->input('price_from'));
            }
            if ($request->filled('price_to')) {
                $car->where('price', '<=', (int) $request->input('price_to'));
            }
        });
    }

  /**
   * @param  Builder<CarListing>  $query
   */
    private function applySorting(Builder $query, Request $request): void
    {
        $sort = $request->string('sort', 'newest')->toString();

        $priceSub = Car::query()
            ->select('price')
            ->whereColumn('cars.id', 'car_listings.car_id')
            ->limit(1);

        match ($sort) {
            'price_asc' => $query->orderBy($priceSub),
            'price_desc' => $query->orderByDesc($priceSub),
            'ending_soon' => $query->orderBy('ends_at'),
            default => $query->latest('published_at'),
        };
    }

    public function resolvePublicListing(CarListing $listing, ?User $viewer = null): ?CarListing
    {
        $listing = $this->expiryService->syncListingIfExpired($listing);

        $isPublicAd = $listing->listing_type === ListingType::Advertisement
            && $listing->status === CarListingStatus::Active
            && $listing->published_at !== null
            && ($listing->ends_at === null || $listing->ends_at->isFuture());

        $isPublicBidding = $listing->listing_type === ListingType::Bidding
            && $listing->status === CarListingStatus::Active
            && $listing->ends_at !== null
            && $listing->ends_at->isFuture();

        if (! $isPublicAd && ! $isPublicBidding) {
            return null;
        }

        $listing->load([
            'car.owner',
            'car.maker',
            'car.model',
            'car.city',
            'car.primaryImage',
            'car.carType',
            'car.fuelType',
        ])->loadCount(['bids', 'offers']);

        if ($viewer?->isDealer() && (! $isPublicBidding || ! $listing->car->owner?->isCustomer())) {
            return null;
        }

        return $listing;
    }
}