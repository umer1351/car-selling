<?php

namespace Database\Factories;

use App\Models\AdvertisementPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdvertisementPackage>
 */
class AdvertisementPackageFactory extends Factory
{
    protected $model = AdvertisementPackage::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true).' ad pack',
            'price' => fake()->numberBetween(1_000, 50_000),
            'duration_days' => fake()->randomElement([7, 14, 30]),
            'slots' => 1,
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}