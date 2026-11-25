<?php

namespace Database\Factories;

use App\Enums\CarBidStatus;
use App\Models\CarBid;
use App\Models\CarListing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarBid>
 */
class CarBidFactory extends Factory
{
    protected $model = CarBid::class;

    public function definition(): array
    {
        return [
            'car_listing_id' => CarListing::factory(),
            'dealer_id' => User::factory()->dealer(),
            'amount' => fake()->numberBetween(5000, 80000),
            'message' => fake()->optional()->sentence(),
            'status' => CarBidStatus::Pending,
        ];
    }
}