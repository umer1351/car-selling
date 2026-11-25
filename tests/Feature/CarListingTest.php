<?php

use App\Enums\CarListingStatus;
use App\Enums\DealerVerificationStatus;
use App\Enums\ListingType;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\User;
use App\Services\CarListingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $this->service = app(CarListingService::class);
});

function ownedCarFor(User $user): Car
{
  return Car::factory()->create(['user_id' => $user->id]);
}

it('lets a customer create a bidding listing for their own car', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $this->actingAs($customer)
        ->post(route('listings.bidding.store'), [
            'car_id' => $car->id,
            'ends_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect();

    $listing = CarListing::query()->where('car_id', $car->id)->first();
    expect($listing)->not->toBeNull();
    expect($listing->listing_type)->toBe(ListingType::Bidding);
    expect($listing->status)->toBe(CarListingStatus::Active);
});

it('prevents a customer from listing another users car', function () {
    $owner = User::factory()->customer()->create();
    $intruder = User::factory()->customer()->create();
    $car = ownedCarFor($owner);

    $this->actingAs($intruder)
        ->post(route('listings.bidding.store'), [
            'car_id' => $car->id,
            'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ])
        ->assertSessionHasErrors('car_id');
});

it('lets a customer create an advertisement listing as pending payment', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $this->actingAs($customer)
        ->post(route('listings.advertisement.store'), [
            'car_id' => $car->id,
            'allow_dealer_offers' => '1',
        ])
        ->assertRedirect();

    $listing = CarListing::query()->where('car_id', $car->id)->first();
    expect($listing->listing_type)->toBe(ListingType::Advertisement);
    expect($listing->status)->toBe(CarListingStatus::PendingPayment);
    expect($listing->published_at)->toBeNull();
    expect($listing->allow_dealer_offers)->toBeTrue();
});

it('lets an approved dealer create an advertisement listing', function () {
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();
    $car = ownedCarFor($dealer);

    $this->actingAs($dealer)
        ->post(route('listings.advertisement.store'), ['car_id' => $car->id])
        ->assertRedirect();

    expect(CarListing::query()->where('car_id', $car->id)->exists())->toBeTrue();
});

it('prevents pending dealers from creating advertisement listings', function () {
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->create();
    $car = ownedCarFor($dealer);

    $this->actingAs($dealer)
        ->post(route('listings.advertisement.store'), ['car_id' => $car->id])
        ->assertForbidden();
});

it('prevents dealers from creating bidding listings', function () {
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();
    $car = ownedCarFor($dealer);

    $this->actingAs($dealer)
        ->post(route('listings.bidding.store'), [
            'car_id' => $car->id,
            'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ])
        ->assertForbidden();
});

it('prevents duplicate active listings of the same type', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $this->service->createBiddingListing($customer, $car, now()->addWeek());

    expect(fn () => $this->service->createBiddingListing($customer, $car, now()->addWeeks(2)))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('allows the same car to have both listing types', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $this->service->createBiddingListing($customer, $car, now()->addWeek());
    $this->service->createAdvertisementListing($customer, $car, false);

    expect($car->listings()->count())->toBe(2);
    expect($car->listings()->where('listing_type', ListingType::Bidding)->count())->toBe(1);
    expect($car->listings()->where('listing_type', ListingType::Advertisement)->count())->toBe(1);
});

it('preserves closed listing history', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $listing = $this->service->createBiddingListing($customer, $car, now()->addWeek());
    $this->service->closeBiddingListing($customer, $listing);

    expect($listing->fresh()->status)->toBe(CarListingStatus::Closed);
    expect(CarListing::query()->where('car_id', $car->id)->count())->toBe(1);

    $replacement = $this->service->createBiddingListing($customer, $car, now()->addWeeks(2));
    expect(CarListing::query()->where('car_id', $car->id)->count())->toBe(2);
    expect($replacement->status)->toBe(CarListingStatus::Active);
});

it('rejects invalid bidding closing dates in the past', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $this->actingAs($customer)
        ->post(route('listings.bidding.store'), [
            'car_id' => $car->id,
            'ends_at' => now()->subHour()->format('Y-m-d\TH:i'),
        ])
        ->assertSessionHasErrors('ends_at');
});

it('keeps advertisements from becoming active without payment verification', function () {
    $customer = User::factory()->customer()->create();
    $car = ownedCarFor($customer);

    $listing = $this->service->createAdvertisementListing($customer, $car, false);

    expect($listing->status)->not->toBe(CarListingStatus::Active);

    $listing->forceFill(['status' => CarListingStatus::PendingPayment])->save();
    expect($listing->fresh()->status)->toBe(CarListingStatus::PendingPayment);
});

it('prevents users from closing another users listing', function () {
    $owner = User::factory()->customer()->create();
    $other = User::factory()->customer()->create();
    $car = ownedCarFor($owner);
    $listing = $this->service->createBiddingListing($owner, $car, now()->addWeek());

    $this->actingAs($other)
        ->patch(route('listings.close', $listing))
        ->assertForbidden();
});