<?php

namespace Database\Factories;

use App\Enums\ListingOfferStatus;
use App\Models\CarListing;
use App\Models\ListingOffer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ListingOffer>
 */
class ListingOfferFactory extends Factory
{
    protected $model = ListingOffer::class;

    public function definition(): array
    {
        return [
            'amount' => fake()->numberBetween(5_000, 500_000),
            'message' => fake()->optional()->sentence(),
            'status' => ListingOfferStatus::Pending,
        ];
    }
}