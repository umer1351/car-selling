<?php

use App\Enums\CarListingStatus;
use App\Enums\ListingOfferStatus;
use App\Enums\ListingType;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\ListingOffer;
use App\Models\ListingPayment;
use App\Models\User;
use App\Notifications\AdvertisementOfferAccepted;
use App\Notifications\AdvertisementOfferRejected;
use App\Notifications\AdvertisementOfferSubmitted;
use App\Notifications\AdvertisementOfferWithdrawn;
use App\Services\AdvertisementPaymentService;
use App\Services\ListingOfferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $this->offers = app(ListingOfferService::class);
});

function activeAdListingFor(User $owner, bool $allowOffers = true): CarListing
{
    $car = Car::factory()->create(['user_id' => $owner->id]);
    $listing = new CarListing([
        'allow_dealer_offers' => $allowOffers,
        'starts_at' => now(),
        'ends_at' => now()->addWeek(),
        'published_at' => now(),
    ]);
    $listing->car_id = $car->id;
    $listing->listing_type = ListingType::Advertisement;
    $listing->status = CarListingStatus::Active;
    $listing->save();

    return $listing->fresh();
}

function approvedDealerForOffers(): User
{
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();

    return $dealer;
}

it('allows approved dealer to submit an offer', function () {
    Notification::fake();
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);

    $this->actingAs($dealer)
        ->post(route('dealer.advertisement-offers.offers.store', $listing), [
            'amount' => 250_000,
            'message' => 'Interested',
        ])
        ->assertRedirect();

    Notification::assertSentTo($customer, AdvertisementOfferSubmitted::class);
});

it('prevents customer from submitting advertisement offers', function () {
    $customer = User::factory()->customer()->create();
    $listing = activeAdListingFor($customer);

    $this->actingAs($customer)
        ->post(route('dealer.advertisement-offers.offers.store', $listing), ['amount' => 1000])
        ->assertForbidden();
});

it('prevents unapproved dealer from submitting offers', function () {
    $customer = User::factory()->customer()->create();
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->create();
    $listing = activeAdListingFor($customer);

    $this->actingAs($dealer)
        ->post(route('dealer.advertisement-offers.offers.store', $listing), ['amount' => 1000])
        ->assertForbidden();
});

it('prevents dealer from offering on own car', function () {
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($dealer);

    expect(fn () => $this->offers->submitOffer($dealer, $listing, 1000, null))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('prevents offers on bidding listings', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $car = Car::factory()->create(['user_id' => $customer->id]);
    $listing = new CarListing();
    $listing->car_id = $car->id;
    $listing->listing_type = ListingType::Bidding;
    $listing->status = CarListingStatus::Active;
    $listing->ends_at = now()->addWeek();
    $listing->published_at = now();
    $listing->save();

    expect(fn () => $this->offers->submitOffer($dealer, $listing, 1000, null))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('rejects offers when allow_dealer_offers is false', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer, allowOffers: false);

    expect(fn () => $this->offers->submitOffer($dealer, $listing, 1000, null))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('rejects offers on inactive or expired advertisements', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);
    $listing->forceFill(['ends_at' => now()->subHour()])->save();

    expect(fn () => $this->offers->submitOffer($dealer, $listing->fresh(), 1000, null))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('prevents duplicate offers per dealer', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);

    $this->offers->submitOffer($dealer, $listing, 1000, null);

    $this->actingAs($dealer)
        ->post(route('dealer.advertisement-offers.offers.store', $listing), ['amount' => 2000])
        ->assertSessionHasErrors('dealer');
});

it('allows pending offer updates', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);
    $offer = $this->offers->submitOffer($dealer, $listing, 1000, 'hi');

    $this->offers->updateOffer($dealer, $offer, 1500, 'updated');

    expect($offer->fresh()->amount)->toBe(1500);
});

it('prevents editing terminal offers', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);
    $offer = $this->offers->submitOffer($dealer, $listing, 1000, null);
    $offer->forceFill(['status' => ListingOfferStatus::Accepted])->save();

    expect(fn () => $this->offers->updateOffer($dealer, $offer, 2000, null))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('only listing owner can view received offers', function () {
    $owner = User::factory()->customer()->create();
    $other = User::factory()->customer()->create();
    $listing = activeAdListingFor($owner);

    $this->actingAs($owner)->get(route('listings.offers.index', $listing))->assertOk();
    $this->actingAs($other)->get(route('listings.offers.index', $listing))->assertForbidden();
});

it('acceptance rejects competing pending offers', function () {
    Notification::fake();
    $customer = User::factory()->customer()->create();
    $dealerA = approvedDealerForOffers();
    $dealerB = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);

    $offerA = $this->offers->submitOffer($dealerA, $listing, 1000, null);
    $offerB = $this->offers->submitOffer($dealerB, $listing, 2000, null);

    $this->offers->acceptOffer($customer, $offerB);

    expect($offerA->fresh()->status)->toBe(ListingOfferStatus::Rejected);
    expect($offerB->fresh()->status)->toBe(ListingOfferStatus::Accepted);
});

it('prevents multiple accepted offers', function () {
    $customer = User::factory()->customer()->create();
    $dealerA = approvedDealerForOffers();
    $dealerB = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);

    $offerA = $this->offers->submitOffer($dealerA, $listing, 1000, null);
    $offerB = $this->offers->submitOffer($dealerB, $listing, 2000, null);

    $this->offers->acceptOffer($customer, $offerA);

    expect(fn () => $this->offers->acceptOffer($customer, $offerB))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('keeps advertisement active after offer acceptance', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);
    $endsAt = $listing->ends_at->copy();

    $offer = $this->offers->submitOffer($dealer, $listing, 1000, null);
    $this->offers->acceptOffer($customer, $offer);

    $listing->refresh();
    expect($listing->status)->toBe(CarListingStatus::Active);
    expect($listing->ends_at->eq($endsAt))->toBeTrue();
});

it('does not affect payment records when offers are accepted', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);

    $paymentsBefore = ListingPayment::query()->count();
    $offer = $this->offers->submitOffer($dealer, $listing, 1000, null);
    $this->offers->acceptOffer($customer, $offer);

    expect(ListingPayment::query()->count())->toBe($paymentsBefore);
});

it('dispatches notifications to correct users', function () {
    $customer = User::factory()->customer()->create();
    $dealer = approvedDealerForOffers();
    $listing = activeAdListingFor($customer);

    Notification::fake();
    $offer = $this->offers->submitOffer($dealer, $listing, 1000, null);
    Notification::assertSentTo($customer, AdvertisementOfferSubmitted::class);

    Notification::fake();
    $this->offers->rejectOffer($customer, $offer);
    Notification::assertSentTo($dealer, AdvertisementOfferRejected::class);

    $dealerB = approvedDealerForOffers();
    $listingB = activeAdListingFor($customer);
    $pending = $this->offers->submitOffer($dealerB, $listingB, 2200, null);

    Notification::fake();
    $this->offers->acceptOffer($customer, $pending);
    Notification::assertSentTo($dealerB, AdvertisementOfferAccepted::class);

    Notification::fake();
    $dealerC = approvedDealerForOffers();
    $listingC = activeAdListingFor($customer);
    $withdrawn = $this->offers->submitOffer($dealerC, $listingC, 5000, null);
    $this->offers->withdrawOffer($dealerC, $withdrawn);
    Notification::assertSentTo($customer, AdvertisementOfferWithdrawn::class);
});