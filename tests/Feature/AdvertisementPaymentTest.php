<?php

use App\Enums\CarListingStatus;
use App\Enums\ListingPaymentStatus;
use App\Enums\ListingType;
use App\Models\AdvertisementPackage;
use App\Models\BankAccount;
use App\Models\Car;
use App\Models\CarListing;
use App\Models\DealerProfile;
use App\Models\ListingPayment;
use App\Models\User;
use App\Services\AdvertisementListingExpiryService;
use App\Services\AdvertisementPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    Storage::fake('local');
    $this->payments = app(AdvertisementPaymentService::class);
    $this->expiry = app(AdvertisementListingExpiryService::class);
});

function adListingFor(User $owner): CarListing
{
    $car = Car::factory()->create(['user_id' => $owner->id]);
    $listing = new CarListing();
    $listing->car_id = $car->id;
    $listing->listing_type = ListingType::Advertisement;
    $listing->status = CarListingStatus::PendingPayment;
    $listing->save();

    return $listing->fresh();
}

function approvedDealerUser(): User
{
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();

    return $dealer;
}

function paymentPayload(AdvertisementPackage $package): array
{
    return [
        'advertisement_package_id' => $package->id,
        'transaction_reference' => 'TXN-TEST-001',
        'proof' => UploadedFile::fake()->image('proof.jpg'),
    ];
}

it('lets customer create advertisement payment', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create(['price' => 12_000]);
    BankAccount::factory()->create();

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertRedirect(route('listings.show', $listing));

    $payment = ListingPayment::query()->first();
    expect($payment->amount)->toBe(12_000);
    expect($payment->status)->toBe(ListingPaymentStatus::Pending);
});

it('lets approved dealer create advertisement payment', function () {
    $dealer = approvedDealerUser();
    $listing = adListingFor($dealer);
    $package = AdvertisementPackage::factory()->create();
    BankAccount::factory()->create();

    $this->actingAs($dealer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertRedirect();
});

it('blocks unapproved dealer from advertisement payment', function () {
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->create();
    $listing = adListingFor($dealer);
    $package = AdvertisementPackage::factory()->create();

    $this->actingAs($dealer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertForbidden();
});

it('prevents paying for another users listing', function () {
    $owner = User::factory()->customer()->create();
    $intruder = User::factory()->customer()->create();
    $listing = adListingFor($owner);
    $package = AdvertisementPackage::factory()->create();

    $this->actingAs($intruder)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertForbidden();
});

it('prevents bidding listing from advertisement payment flow', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $listing->forceFill(['listing_type' => ListingType::Bidding, 'status' => CarListingStatus::Active])->save();
    $package = AdvertisementPackage::factory()->create();

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertForbidden();
});

it('rejects inactive package selection', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->inactive()->create();

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertSessionHasErrors('advertisement_package_id');
});

it('ignores browser supplied package price manipulation', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create(['price' => 25_000]);
    BankAccount::factory()->create();

    $payload = paymentPayload($package);
    $payload['amount'] = 1;

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), $payload)
        ->assertRedirect();

    expect(ListingPayment::query()->first()->amount)->toBe(25_000);
});

it('rejects invalid transaction reference and proof', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create();

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), [
            'advertisement_package_id' => $package->id,
            'transaction_reference' => 'ab',
            'proof' => UploadedFile::fake()->create('doc.exe', 100),
        ])
        ->assertSessionHasErrors(['transaction_reference', 'proof']);
});

it('denies unauthorized users from payment proof', function () {
    $owner = User::factory()->customer()->create();
    $other = User::factory()->customer()->create();
    $listing = adListingFor($owner);
    $package = AdvertisementPackage::factory()->create();

    $payment = $this->payments->submitPayment(
        $owner,
        $listing,
        $package,
        'TXN-SEC',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->actingAs($other)
        ->get(route('admin.payments.proof', $payment))
        ->assertForbidden();

    auth()->logout();

    $this->get(route('admin.payments.proof', $payment))
        ->assertRedirect(route('login'));
});

it('prevents non admin from verifying payment', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create();
    $payment = $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-NOADMIN',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->actingAs($customer)
        ->patch(route('admin.payments.verify', $payment))
        ->assertForbidden();
});

it('lets admin verify pending payment and activates listing', function () {
    $customer = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create(['duration_days' => 14]);

    $payment = $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-OK',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->travel(0);

    $this->actingAs($admin)
        ->patch(route('admin.payments.verify', $payment))
        ->assertRedirect();

    $listing->refresh();
    $payment->refresh();

    expect($payment->status)->toBe(ListingPaymentStatus::Verified);
    expect($listing->status)->toBe(CarListingStatus::Active);
    expect($listing->published_at)->not->toBeNull();
    expect((int) $listing->ends_at->diffInDays($listing->starts_at, absolute: true))->toBe(14);
});

it('cannot verify twice or extend expiry on repeat', function () {
    $customer = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create(['duration_days' => 7]);

    $payment = $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-DUP',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->actingAs($admin)->patch(route('admin.payments.verify', $payment));
    $firstEndsAt = $listing->fresh()->ends_at;

    expect(fn () => $this->payments->verifyPayment($admin, $payment->fresh()))
        ->toThrow(Illuminate\Validation\ValidationException::class);

    expect($listing->fresh()->ends_at->eq($firstEndsAt))->toBeTrue();
});

it('does not activate listing when payment rejected', function () {
    $customer = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create();

    $payment = $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-BAD',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->actingAs($admin)
        ->patch(route('admin.payments.reject', $payment), ['rejection_reason' => 'Unreadable proof'])
        ->assertRedirect();

    expect($listing->fresh()->status)->toBe(CarListingStatus::PendingPayment);
});

it('allows resubmission after rejection preserving history', function () {
    $customer = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create();

    $first = $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-1',
        UploadedFile::fake()->image('one.jpg')
    );

    $this->payments->rejectPayment($admin, $first, 'Try again');

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertRedirect();

    expect(ListingPayment::query()->where('car_listing_id', $listing->id)->count())->toBe(2);
});

it('prevents duplicate pending payment submissions', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create();

    $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-P1',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->actingAs($customer)
        ->post(route('listings.payment.store', $listing), paymentPayload($package))
        ->assertForbidden();
});

it('expires active advertisement listings', function () {
    $customer = User::factory()->customer()->create();
    $car = Car::factory()->create(['user_id' => $customer->id]);
    $listing = new CarListing();
    $listing->car_id = $car->id;
    $listing->listing_type = ListingType::Advertisement;
    $listing->status = CarListingStatus::Active;
    $listing->starts_at = now()->subDays(10);
    $listing->ends_at = now()->subDay();
    $listing->published_at = now()->subDays(10);
    $listing->save();

    expect($this->expiry->expireDueAdvertisements())->toBe(1);
    expect($listing->fresh()->status)->toBe(CarListingStatus::Expired);
});

it('does not expire bidding listings', function () {
    $customer = User::factory()->customer()->create();
    $listing = adListingFor($customer);
    $listing->forceFill([
        'listing_type' => ListingType::Bidding,
        'status' => CarListingStatus::Active,
        'ends_at' => now()->subDay(),
        'published_at' => now()->subWeek(),
    ])->save();

    expect($this->expiry->expireDueAdvertisements())->toBe(0);
    expect($listing->fresh()->status)->toBe(CarListingStatus::Active);
});

it('syncs expired status when viewing listing', function () {
    $customer = User::factory()->customer()->create();
    $car = Car::factory()->create(['user_id' => $customer->id]);
    $listing = CarListing::factory()->advertisement()->create([
        'car_id' => $car->id,
        'status' => CarListingStatus::Active,
        'starts_at' => now()->subWeek(),
        'ends_at' => now()->subHour(),
        'published_at' => now()->subWeek(),
    ]);

    $this->actingAs($customer)
        ->get(route('listings.show', $listing))
        ->assertOk();

    expect($listing->fresh()->status)->toBe(CarListingStatus::Expired);
});

it('rejects competing pending payments from accepting twice via admin', function () {
    $customer = User::factory()->customer()->create();
    $admin = User::factory()->admin()->create();
    $listing = adListingFor($customer);
    $package = AdvertisementPackage::factory()->create();

    $payment = $this->payments->submitPayment(
        $customer,
        $listing,
        $package,
        'TXN-COMP',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->payments->verifyPayment($admin, $payment);

    $listing->forceFill(['status' => CarListingStatus::PendingPayment])->save();

    expect(fn () => $this->payments->verifyPayment($admin, $payment->fresh()))
        ->toThrow(Illuminate\Validation\ValidationException::class);
});

it('grants remaining advertisement slots when a dealer package is verified', function () {
    $dealer = approvedDealerUser();
    $admin = User::factory()->admin()->create();
    $listing = adListingFor($dealer);
    $package = AdvertisementPackage::factory()->create([
        'name' => '5 cars',
        'price' => 500,
        'slots' => 5,
        'duration_days' => 30,
    ]);

    $payment = $this->payments->submitPayment(
        $dealer,
        $listing,
        $package,
        'TXN-SLOTS',
        UploadedFile::fake()->image('proof.jpg')
    );

    $this->payments->verifyPayment($admin, $payment);

    expect($dealer->dealerProfile->fresh()->advertisement_slots)->toBe(4);
    expect($listing->fresh()->status)->toBe(CarListingStatus::Active);

    $nextCar = Car::factory()->create(['user_id' => $dealer->id]);
    $next = app(\App\Services\CarListingService::class)->createAdvertisementListing($dealer, $nextCar);

    expect($next->status)->toBe(CarListingStatus::Active);
    expect($next->allow_dealer_offers)->toBeFalse();
    expect($dealer->dealerProfile->fresh()->advertisement_slots)->toBe(3);
});