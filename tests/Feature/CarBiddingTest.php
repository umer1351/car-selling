<?php

use App\Enums\CarBidStatus;
use App\Enums\CarListingStatus;
use App\Enums\DealerVerificationStatus;
use App\Enums\ListingType;
use App\Models\Car;
use App\Models\CarBid;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\User;
use App\Services\CarBiddingService;
use App\Services\CarListingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $this->bidding = app(CarBiddingService::class);
    $this->listings = app(CarListingService::class);
});

function biddingListingFor(User $owner): CarListing
{
    $car = Car::factory()->create(['user_id' => $owner->id]);

    $listing = new CarListing([
        'allow_dealer_offers' => false,
        'starts_at' => now(),
        'ends_at' => now()->addWeek(),
    ]);
    $listing->car_id = $car->id;
    $listing->listing_type = ListingType::Bidding;
    $listing->status = CarListingStatus::Active;
    $listing->published_at = now();
    $listing->save();

    return $listing->fresh();
}

function approvedDealer(): User
{
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();

    return $dealer;
}

it('allows approved dealer to submit bid', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $listing = biddingListingFor($customer);

    $this->actingAs($dealer)
        ->post(route('dealer.bidding.bids.store', $listing), ['amount' => 25000])
        ->assertRedirect();

    expect(CarBid::query()->where('car_listing_id', $listing->id)->count())->toBe(1);
});

it('prevents customer from submitting bid', function () {
    $customer = User::factory()->customer()->create();
    $other = User::factory()->customer()->create();
    $listing = biddingListingFor($other);

    $this->actingAs($customer)
        ->post(route('dealer.bidding.bids.store', $listing), ['amount' => 25000])
        ->assertForbidden();
});

it('prevents pending dealer from submitting bid', function () {
    $customer = User::factory()->customer()->create();
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->create();
    $listing = biddingListingFor($customer);

    $this->actingAs($dealer)
        ->post(route('dealer.bidding.bids.store', $listing), ['amount' => 25000])
        ->assertForbidden();
});

it('prevents unverified dealer from submitting bid via service', function () {
    $customer = User::factory()->customer()->create();
    $dealer = User::factory()->dealer()->unverified()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();
    $listing = biddingListingFor($customer);

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 12000, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('prevents dealer from bidding on own car', function () {
    $dealer = approvedDealer();
    $listing = biddingListingFor($dealer);

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 15000, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('prevents bidding on advertisement listing', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $car = Car::factory()->create(['user_id' => $customer->id]);
    $listing = new CarListing(['allow_dealer_offers' => true]);
    $listing->car_id = $car->id;
    $listing->listing_type = ListingType::Advertisement;
    $listing->status = CarListingStatus::PendingPayment;
    $listing->save();

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 15000, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('prevents bidding on closed listing', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $listing = biddingListingFor($customer);
    $listing->forceFill(['status' => CarListingStatus::Closed, 'closed_at' => now()])->save();

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 15000, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('prevents bidding on expired listing', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $listing = biddingListingFor($customer);
    $listing->forceFill(['ends_at' => now()->subHour()])->save();

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 15000, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('rejects invalid and zero bid amounts', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $listing = biddingListingFor($customer);

    $this->actingAs($dealer)
        ->post(route('dealer.bidding.bids.store', $listing), ['amount' => 0])
        ->assertSessionHasErrors('amount');

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 0, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('prevents duplicate bids from same dealer', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $listing = biddingListingFor($customer);

    $this->bidding->submitBid($dealer, $listing, 10000, null);

    expect(fn () => $this->bidding->submitBid($dealer, $listing, 11000, null))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('allows dealer to update pending bid', function () {
    $dealer = approvedDealer();
    $listing = biddingListingFor(User::factory()->customer()->create());
    $bid = $this->bidding->submitBid($dealer, $listing, 10000, 'first');

    $this->actingAs($dealer)
        ->put(route('dealer.bidding.bids.update', $bid), ['amount' => 12000, 'message' => 'revised'])
        ->assertRedirect();

    expect($bid->fresh()->amount)->toBe(12000);
});

it('prevents dealer from updating accepted bid', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $dealerTwo = approvedDealer();
    $listing = biddingListingFor($customer);
    $bid = $this->bidding->submitBid($dealer, $listing, 10000, null);
    $other = $this->bidding->submitBid($dealerTwo, $listing, 12000, null);
    $this->bidding->acceptBid($customer, $other);

    $this->actingAs($dealer)
        ->put(route('dealer.bidding.bids.update', $bid), ['amount' => 15000])
        ->assertForbidden();
});

it('allows customer to view bids on own listing', function () {
    $customer = User::factory()->customer()->create();
    $listing = biddingListingFor($customer);
    $this->bidding->submitBid(approvedDealer(), $listing, 9000, null);

    $this->actingAs($customer)
        ->get(route('listings.bids.index', $listing))
        ->assertOk();
});

it('prevents customer from viewing bids on another users listing', function () {
    $owner = User::factory()->customer()->create();
    $intruder = User::factory()->customer()->create();
    $listing = biddingListingFor($owner);

    $this->actingAs($intruder)
        ->get(route('listings.bids.index', $listing))
        ->assertForbidden();
});

it('allows customer to accept a pending bid', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealer();
    $listing = biddingListingFor($customer);
    $bid = $this->bidding->submitBid($dealer, $listing, 18000, null);

    $this->actingAs($customer)
        ->patch(route('listings.bids.accept', [$listing, $bid]))
        ->assertRedirect();

    expect($bid->fresh()->status)->toBe(CarBidStatus::Accepted);
});

it('closes listing when bid is accepted', function () {
    $customer = User::factory()->customer()->create();
    $bid = $this->bidding->submitBid(approvedDealer(), biddingListingFor($customer), 20000, null);

    $this->bidding->acceptBid($customer, $bid);

    expect($bid->listing->fresh()->status)->toBe(CarListingStatus::Closed);
    expect($bid->listing->fresh()->closed_at)->not->toBeNull();
});

it('rejects competing bids when one is accepted', function () {
    $customer = User::factory()->customer()->create();
    $listing = biddingListingFor($customer);
    $low = $this->bidding->submitBid(approvedDealer(), $listing, 15000, null);
    $high = $this->bidding->submitBid(approvedDealer(), $listing, 20000, null);

    $this->bidding->acceptBid($customer, $high);

    expect($low->fresh()->status)->toBe(CarBidStatus::Rejected);
    expect($high->fresh()->status)->toBe(CarBidStatus::Accepted);
});

it('allows only one accepted bid per listing', function () {
    $customer = User::factory()->customer()->create();
    $listing = biddingListingFor($customer);
    $first = $this->bidding->submitBid(approvedDealer(), $listing, 15000, null);
    $second = $this->bidding->submitBid(approvedDealer(), $listing, 16000, null);

    $this->bidding->acceptBid($customer, $first);

    expect(fn () => $this->bidding->acceptBid($customer, $second->fresh()))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('safely rejects repeated acceptance requests', function () {
    $customer = User::factory()->customer()->create();
    $listing = biddingListingFor($customer);
    $bid = $this->bidding->submitBid(approvedDealer(), $listing, 19000, null);

    $this->bidding->acceptBid($customer, $bid);

    expect(fn () => $this->bidding->acceptBid($customer, $bid->fresh()))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});

it('allows dealer to withdraw pending bid', function () {
    $dealer = approvedDealer();
    $listing = biddingListingFor(User::factory()->customer()->create());
    $bid = $this->bidding->submitBid($dealer, $listing, 14000, null);

    $this->actingAs($dealer)
        ->patch(route('dealer.bidding.bids.withdraw', $bid))
        ->assertRedirect();

    expect($bid->fresh()->status)->toBe(CarBidStatus::Withdrawn);
});