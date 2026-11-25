<?php

namespace Database\Factories;

use App\Enums\ListingPaymentStatus;
use App\Models\AdvertisementPackage;
use App\Models\CarListing;
use App\Models\ListingPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ListingPayment>
 */
class ListingPaymentFactory extends Factory
{
    protected $model = ListingPayment::class;

    public function definition(): array
    {
        return [
            'transaction_reference' => strtoupper(fake()->bothify('TXN-########')),
            'proof_path' => 'payment-proofs/'.fake()->uuid().'.jpg',
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (ListingPayment $payment) {
            if (! $payment->car_listing_id) {
                $listing = CarListing::factory()->advertisement()->create();
                $payment->car_listing_id = $listing->id;
                $payment->user_id = $listing->car->user_id;
            }

            if (! $payment->advertisement_package_id) {
                $package = AdvertisementPackage::factory()->create();
                $payment->advertisement_package_id = $package->id;
                $payment->amount = $package->price;
            }

            if (! isset($payment->status)) {
                $payment->status = ListingPaymentStatus::Pending;
            }
        });
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => ListingPaymentStatus::Pending]);
    }

    public function verified(): static
    {
        return $this->state(fn () => [
            'status' => ListingPaymentStatus::Verified,
            'verified_at' => now(),
            'verified_by' => User::factory()->admin(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => ListingPaymentStatus::Rejected,
            'rejected_at' => now(),
            'rejection_reason' => 'Invalid proof',
        ]);
    }
}