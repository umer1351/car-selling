<?php

use App\Enums\DealerVerificationStatus;
use App\Enums\UserRole;
use App\Models\City;
use App\Models\DealerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
});

it('assigns customer role to new registrations and rejects admin account type', function () {
    $response = $this->post('/register', [
        'account_type' => UserRole::Customer->value,
        'name' => 'New Buyer',
        'email' => 'buyer-phase3@example.com',
        'phone' => '1234567890',
        'password' => 'password123',
        'confirmPassword' => 'password123',
        'role' => UserRole::Admin->value,
    ]);

    $response->assertRedirect(route('login'));

    $user = User::query()->where('email', 'buyer-phase3@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe(UserRole::Customer);
});

it('backfills existing users as customers after migration defaults', function () {
    User::factory()->count(2)->create();

    expect(User::query()->where('role', '!=', UserRole::Customer->value)->count())->toBe(0);
});

it('prevents customers from accessing dealer-only portal', function () {
    $user = User::factory()->customer()->create();

    $this->actingAs($user)
        ->get(route('dealer.portal.index'))
        ->assertForbidden();
});

it('prevents pending dealers from accessing approved dealer portal', function () {
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->create([
        'verification_status' => DealerVerificationStatus::Pending,
    ]);

    $this->actingAs($dealer)
        ->get(route('dealer.portal.index'))
        ->assertForbidden();
});

it('allows approved dealers to access dealer portal', function () {
    $dealer = User::factory()->dealer()->create();
    DealerProfile::factory()->for($dealer)->approved()->create();

    $this->actingAs($dealer)
        ->get(route('dealer.portal.index'))
        ->assertOk();
});

it('prevents customers from accessing admin dealer management', function () {
    $user = User::factory()->customer()->create();

    $this->actingAs($user)
        ->get(route('admin.dealers.index'))
        ->assertForbidden();
});

it('prevents dealer from updating another dealers profile', function () {
    $dealerA = User::factory()->dealer()->create();
    $dealerB = User::factory()->dealer()->create();
    $profileB = DealerProfile::factory()->for($dealerB)->create();

    $cityId = City::query()->value('id');

    $this->actingAs($dealerA)
        ->put(route('dealer.profile.update', $profileB), [
            'business_name' => 'Hijacked LLC',
            'contact_person' => 'Someone',
            'business_phone' => '9999999999',
            'business_email' => 'hijack@example.com',
            'business_address' => '1 Fake St',
            'city_id' => $cityId,
            'description' => 'Nope',
        ])
        ->assertForbidden();
});

it('creates dealer profile from customer application and promotes role to dealer', function () {
    $customer = User::factory()->customer()->create();
    $cityId = City::query()->value('id');

    $this->actingAs($customer)
        ->post(route('dealer.profile.store'), [
            'business_name' => 'Metro Motors',
            'contact_person' => $customer->name,
            'business_phone' => '5551234567',
            'business_email' => 'metro@example.com',
            'business_address' => '100 Main St',
            'city_id' => $cityId,
            'description' => 'Quality used cars',
        ])
        ->assertRedirect(route('dealer.profile.show'));

    $customer->refresh();
    expect($customer->role)->toBe(UserRole::Dealer);
    expect($customer->dealerProfile)->not->toBeNull();
    expect($customer->dealerProfile->verification_status)->toBe(DealerVerificationStatus::Pending);
});

it('allows admin to approve dealers', function () {
    $admin = User::factory()->admin()->create();
    $dealer = User::factory()->dealer()->create();
    $profile = DealerProfile::factory()->for($dealer)->create();

    $this->actingAs($admin)
        ->patch(route('admin.dealers.approve', $profile))
        ->assertRedirect();

    expect($profile->fresh()->verification_status)->toBe(DealerVerificationStatus::Approved);
});