<?php

namespace Database\Factories;

use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Models\Car;
use App\Models\CarListing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarListing>
 */
class CarListingFactory extends Factory
{
    protected $model = CarListing::class;

    public function definition(): array
    {
        return [
            'car_id' => Car::factory(),
            'listing_type' => ListingType::Bidding,
            'status' => CarListingStatus::Active,
            'allow_dealer_offers' => false,
            'starts_at' => now(),
            'ends_at' => now()->addWeek(),
            'published_at' => now(),
        ];
    }

    public function advertisement(): static
    {
        return $this->state(fn () => [
            'listing_type' => ListingType::Advertisement,
            'status' => CarListingStatus::PendingPayment,
            'published_at' => null,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'status' => CarListingStatus::Closed,
            'closed_at' => now(),
        ]);
    }
}