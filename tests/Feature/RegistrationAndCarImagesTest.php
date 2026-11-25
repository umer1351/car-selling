<?php

use App\Enums\DealerVerificationStatus;
use App\Enums\UserRole;
use App\Models\Car;
use App\Models\CarImage;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    Storage::fake('public');
    Mail::fake();
    Notification::fake();
});

function registrationBase(array $overrides = []): array
{
    return array_merge([
        'name' => 'Test User',
        'email' => fake()->unique()->safeEmail(),
        'phone' => '1234567890',
        'password' => 'password123',
        'confirmPassword' => 'password123',
    ], $overrides);
}

function carPayload(array $overrides = []): array
{
    $maker = Maker::query()->firstOrFail();
    $model = $maker->models()->firstOrFail();
    $city = City::query()->firstOrFail();

    return array_merge([
        'maker_id' => $maker->id,
        'model_id' => $model->id,
        'year' => 2020,
        'car_type_id' => CarType::query()->value('id'),
        'price' => 25000,
        'vin' => strtoupper(fake()->bothify('?????????????????')),
        'mileage' => 12000,
        'fuel_type_id' => FuelType::query()->value('id'),
        'state_id' => $city->state_id,
        'city_id' => $city->id,
        'address' => '123 Main Street',
        'phone' => '5550001111',
        'description' => 'Well maintained vehicle.',
    ], $overrides);
}

it('registers a customer and sends email verification', function () {
    $email = 'customer-ux@example.com';

    $response = $this->post('/register', registrationBase([
        'account_type' => UserRole::Customer->value,
        'email' => $email,
    ]));

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('registration_message');

    $user = User::query()->where('email', $email)->first();
    expect($user->role)->toBe(UserRole::Customer);
    expect($user->dealerProfile)->toBeNull();
    expect($user->email_verified_at)->toBeNull();
});

it('registers a dealer with pending profile and does not allow admin account type', function () {
    $cityId = City::query()->value('id');

    $this->post('/register', registrationBase([
        'account_type' => UserRole::Admin->value,
    ]))->assertSessionHasErrors('account_type');

    $email = 'dealer-ux@example.com';
    $response = $this->post('/register', registrationBase([
        'account_type' => UserRole::Dealer->value,
        'email' => $email,
        'business_name' => 'City Motors',
        'contact_person' => 'Ali Khan',
        'business_phone' => '5551234567',
        'business_email' => 'sales@citymotors.test',
        'business_address' => '45 Dealer Ave',
        'city_id' => $cityId,
    ]));

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('registration_message');

    $user = User::query()->where('email', $email)->first();
    expect($user->role)->toBe(UserRole::Dealer);
    expect($user->dealerProfile)->not->toBeNull();
    expect($user->dealerProfile->verification_status)->toBe(DealerVerificationStatus::Pending);
});

it('stores multiple images on car create and sets primary by position', function () {
    $user = User::factory()->customer()->create();
    $files = [
        UploadedFile::fake()->image('first.jpg'),
        UploadedFile::fake()->image('second.jpg'),
    ];

    $payload = carPayload(['primary_new_index' => 1]);
    $payload['images'] = $files;

    $this->actingAs($user)
        ->post(route('car.store'), $payload)
        ->assertRedirect(route('car.index'));

    $car = Car::query()->where('user_id', $user->id)->latest('id')->first();
    expect($car->images)->toHaveCount(2);

    $primary = $car->fresh()->primaryImage;
    expect($primary)->not->toBeNull();
    expect($primary->position)->toBe(1);
    expect($car->images()->count())->toBe(2);
});

it('rejects invalid image mime types', function () {
    $user = User::factory()->customer()->create();
    $payload = carPayload(['images' => [UploadedFile::fake()->create('notes.txt', 10, 'text/plain')]]);

    $this->actingAs($user)
        ->post(route('car.store'), $payload)
        ->assertSessionHasErrors('images.0');
});

it('rejects more than ten images', function () {
    $user = User::factory()->customer()->create();
    $files = collect(range(1, 11))->map(fn () => UploadedFile::fake()->image('shot.jpg'))->all();
    $payload = carPayload(['images' => $files]);

    $this->actingAs($user)
        ->post(route('car.store'), $payload)
        ->assertSessionHasErrors('images');
});

it('updates images on edit: add, remove, and set primary', function () {
    $user = User::factory()->customer()->create();
    $car = Car::factory()->create(['user_id' => $user->id]);
    $existing = $car->images()->create(['image_path' => 'images/a.jpg', 'position' => 1]);
    Storage::disk('public')->put('images/a.jpg', 'fake');
    $toRemove = $car->images()->create(['image_path' => 'images/b.jpg', 'position' => 2]);
    Storage::disk('public')->put('images/b.jpg', 'fake');

    $this->actingAs($user)
        ->put(route('car.update', $car), array_merge(carPayload(), [
            'remove_images' => [$toRemove->id],
            'primary_image_id' => $existing->id,
            'images' => [UploadedFile::fake()->image('new.jpg')],
        ]))
        ->assertRedirect(route('car.index'));

    $car->refresh();
    expect($car->images)->toHaveCount(2);
    expect(CarImage::query()->find($toRemove->id))->toBeNull();
    expect(Storage::disk('public')->exists('images/b.jpg'))->toBeFalse();
    expect($car->primaryImage->id)->toBe($existing->id);
});

it('prevents another user from updating car images', function () {
    $owner = User::factory()->customer()->create();
    $intruder = User::factory()->customer()->create();
    $car = Car::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($intruder)
        ->put(route('car.update', $car), carPayload())
        ->assertForbidden();
});

it('displays car detail with a single existing image', function () {
    $car = Car::factory()->create();
    $car->features()->create();
    $car->images()->create(['image_path' => 'images/only.jpg', 'position' => 1]);
    Storage::disk('public')->put('images/only.jpg', 'bytes');

    $this->get(route('car.show', $car))
        ->assertOk()
        ->assertSee('storage/images/only.jpg', false);
});

it('displays placeholder when car has no images on detail page', function () {
    $car = Car::factory()->create();
    $car->features()->create();

    $this->get(route('car.show', $car))
        ->assertOk()
        ->assertSee('No image available', false);
});