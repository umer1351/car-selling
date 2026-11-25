<?php

namespace App\Models;

use App\Enums\CarListingStatus;
use App\Enums\ListingPaymentStatus;
use App\Enums\ListingType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarListing extends Model
{
    /** @use HasFactory<\Database\Factories\CarListingFactory> */
    use HasFactory;

    protected $fillable = [
        'allow_dealer_offers',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'listing_type' => ListingType::class,
            'status' => CarListingStatus::class,
            'allow_dealer_offers' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'published_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function bids(): HasMany
    {
        return $this->hasMany(CarBid::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ListingPayment::class);
    }

    public function verifiedPayment(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ListingPayment::class)
            ->where('status', ListingPaymentStatus::Verified);
    }

    public function isBiddingListing(): bool
    {
        return $this->listing_type === ListingType::Bidding;
    }

    public function isAdvertisementListing(): bool
    {
        return $this->listing_type === ListingType::Advertisement;
    }

    public function isActive(): bool
    {
        return $this->status === CarListingStatus::Active;
    }

    public function hasExpired(): bool
    {
        return $this->ends_at !== null && $this->ends_at->isPast();
    }

    public function acceptsBids(): bool
    {
        return $this->isBiddingListing()
            && $this->isActive()
            && ! $this->hasExpired();
    }

    public function offers(): HasMany
    {
        return $this->hasMany(ListingOffer::class);
    }

    public function acceptsDealerOffers(): bool
    {
        return $this->isAdvertisementListing()
            && $this->allow_dealer_offers
            && $this->isActive()
            && ! $this->hasExpired();
    }

    public function isOwnedBy(User $user): bool
    {
        $this->loadMissing('car.owner');

        return $this->car->owner->is($user);
    }

  /**
   * @param  Builder<CarListing>  $query
   * @return Builder<CarListing>
   */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', array_map(
            fn (CarListingStatus $status) => $status->value,
            CarListingStatus::openStatuses()
        ));
    }
}