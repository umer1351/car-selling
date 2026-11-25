<?php

namespace Database\Factories;

use App\Enums\DealerVerificationStatus;
use App\Models\City;
use App\Models\DealerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DealerProfile>
 */
class DealerProfileFactory extends Factory
{
    protected $model = DealerProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->dealer(),
            'business_name' => fake()->company(),
            'contact_person' => fake()->name(),
            'business_phone' => fake()->numerify('##########'),
            'business_email' => fake()->companyEmail(),
            'business_address' => fake()->streetAddress(),
            'city_id' => City::query()->inRandomOrder()->value('id'),
            'description' => fake()->optional()->paragraph(),
            'verification_status' => DealerVerificationStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'verification_status' => DealerVerificationStatus::Approved,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'verification_status' => DealerVerificationStatus::Rejected,
        ]);
    }
}