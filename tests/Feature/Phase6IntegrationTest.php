<?php

use App\Enums\CarBidStatus;
use App\Enums\CarListingStatus;
use App\Enums\ListingType;
use App\Models\AdvertisementPackage;
use App\Models\BankAccount;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\User;
use App\Services\AdvertisementListingExpiryService;
use App\Services\AdvertisementPaymentService;
use App\Services\CarBiddingService;
use App\Services\CarListingService;
use App\Services\ListingOfferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    Storage::fake('local');
});

function phase6Customer(): User
{
    return User::factory()->customer()->create();
}

function phase6ApprovedDealer(): User
{
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();

    return $dealer;
}

function phase6Car(User $owner): Car
{
    return Car::factory()->create(['user_id' => $owner->id, 'published_at' => null]);
}

it('workflow A: paid advertisement becomes publicly visible after admin verification', function () {
    $customer = phase6Customer();
    $admin = User::factory()->admin()->create();
    $car = phase6Car($customer);
    $package = AdvertisementPackage::factory()->create();
    BankAccount::factory()->create();

    $listing = app(CarListingService::class)->createAdvertisementListing($customer, $car, false);

    $this->get(route('marketplace.show', $listing))->assertNotFound();

    $payment = app(AdvertisementPaymentService::class)->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-A',
        UploadedFile::fake()->image('proof.jpg')
    );

    app(AdvertisementPaymentService::class)->verifyPayment($admin, $payment);

    $listing->refresh();
    expect($listing->status)->toBe(CarListingStatus::Active);

    $this->get(route('marketplace.show', $listing))->assertOk();
    $this->get(route('marketplace.index'))->assertSee($car->maker->name);
});

it('workflow B: advertisement offer acceptance keeps listing active', function () {
    $customer = phase6Customer();
    $dealer = phase6ApprovedDealer();
    $listing = CarListing::factory()->advertisement()->create([
        'car_id' => phase6Car($customer)->id,
        'status' => CarListingStatus::Active,
        'allow_dealer_offers' => true,
        'published_at' => now(),
        'ends_at' => now()->addWeek(),
    ]);

    $offer = app(ListingOfferService::class)->submitOffer($dealer, $listing, 400_000, null);
    app(ListingOfferService::class)->acceptOffer($customer, $offer);

    expect($listing->fresh()->status)->toBe(CarListingStatus::Active);
    $this->get(route('marketplace.show', $listing))->assertOk();
});

it('workflow C: bidding accept closes listing', function () {
    $customer = phase6Customer();
    $dealer = phase6ApprovedDealer();
    $car = phase6Car($customer);
    $listing = app(CarListingService::class)->createBiddingListing($customer, $car, now()->addWeek());
    $bid = app(CarBiddingService::class)->submitBid($dealer, $listing, 50_000, null);

    app(CarBiddingService::class)->acceptBid($customer, $bid);

    expect($listing->fresh()->status)->toBe(CarListingStatus::Closed);
    expect($bid->fresh()->status)->toBe(CarBidStatus::Accepted);
});

it('workflow D: expired advertisement disappears from public marketplace', function () {
    $customer = phase6Customer();
    $listing = CarListing::factory()->advertisement()->create([
        'car_id' => phase6Car($customer)->id,
        'status' => CarListingStatus::Active,
        'published_at' => now()->subWeek(),
        'ends_at' => now()->subMinute(),
    ]);

    app(AdvertisementListingExpiryService::class)->expireDueAdvertisements();

    $this->get(route('marketplace.show', $listing))->assertNotFound();
});

it('workflow E: unpaid advertisement never appears publicly', function () {
    $customer = phase6Customer();
    $car = phase6Car($customer);
    $car->update(['published_at' => now()]);

    $listing = app(CarListingService::class)->createAdvertisementListing($customer, $car, false);

    $this->get(route('marketplace.index', ['type' => 'advertisement']))
        ->assertDontSee($car->vin);

    $this->get(route('marketplace.show', $listing))->assertNotFound();
});

it('workflow F: rejects unauthorized dashboard and admin actions', function () {
    $customer = phase6Customer();
    $dealer = phase6ApprovedDealer();

    $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($dealer)->get(route('customer.dashboard'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.payments.index'))->assertForbidden();
});

it('workflow G: legacy car search and home still respond', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('car.search'))->assertOk();
});