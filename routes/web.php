<?php

use App\Http\Controllers\Admin\AdvertisementPackageController as AdminAdvertisementPackageController;
use App\Http\Controllers\Admin\BankAccountController as AdminBankAccountController;
use App\Http\Controllers\Admin\DealerProfileController as AdminDealerProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ListingPaymentController as AdminListingPaymentController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\DealerDashboardController;
use App\Http\Controllers\ListingPaymentController;
use App\Http\Controllers\PublicMarketplaceController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarListingController;
use App\Http\Controllers\Customer\ListingBidController;
use App\Http\Controllers\Customer\ListingOfferController as CustomerListingOfferController;
use App\Http\Controllers\Dealer\AdvertisementOffersMarketplaceController;
use App\Http\Controllers\Dealer\BiddingMarketplaceController;
use App\Http\Controllers\Dealer\CarBidController as DealerCarBidController;
use App\Http\Controllers\Dealer\ListingOfferController as DealerListingOfferController;
use App\Http\Controllers\DealerPortalController;
use App\Http\Controllers\DealerProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\VerifyEmaillController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');
Route::view('/contact', 'pages.contact')->name('contact');

// Auth
Route::get('/register', [RegisterUserController::class, 'create'])->name('register');
Route::post('/register', [RegisterUserController::class, 'store'])->name('register');

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->name('login');
Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

// Verify Email
Route::get('/email/verify', [VerifyEmaillController::class, 'emailNotice'])
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [VerifyEmaillController::class, 'emailVerify'])
    ->middleware(['signed'])->name('verification.verify');

// Public Routes
Route::get('car/search', [CarController::class, 'search'])->name('car.search');
Route::get('/marketplace', [PublicMarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/marketplace/listings/{carListing}', [PublicMarketplaceController::class, 'show'])->name('marketplace.show');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', CustomerDashboardController::class)->name('customer.dashboard');
    Route::get('/dealer/dashboard', DealerDashboardController::class)->name('dealer.dashboard');

    Route::prefix('listings')->name('listings.')->group(function () {
        Route::get('/', [CarListingController::class, 'index'])->name('index');
        Route::get('/choose-type', [CarListingController::class, 'chooseType'])->name('choose');
        Route::get('/bidding/create', [CarListingController::class, 'createBidding'])->name('bidding.create');
        Route::post('/bidding', [CarListingController::class, 'storeBidding'])->name('bidding.store');
        Route::get('/advertisement/create', [CarListingController::class, 'createAdvertisement'])->name('advertisement.create');
        Route::post('/advertisement', [CarListingController::class, 'storeAdvertisement'])->name('advertisement.store');
        Route::get('/{carListing}/bids', [ListingBidController::class, 'index'])->name('bids.index');
        Route::patch('/{carListing}/bids/{carBid}/accept', [ListingBidController::class, 'accept'])->name('bids.accept');
        Route::patch('/{carListing}/bids/{carBid}/reject', [ListingBidController::class, 'reject'])->name('bids.reject');
        Route::get('/{carListing}/offers', [CustomerListingOfferController::class, 'index'])->name('offers.index');
        Route::patch('/{carListing}/offers/{listingOffer}/accept', [CustomerListingOfferController::class, 'accept'])->name('offers.accept');
        Route::patch('/{carListing}/offers/{listingOffer}/reject', [CustomerListingOfferController::class, 'reject'])->name('offers.reject');
        Route::get('/{carListing}/payment', [ListingPaymentController::class, 'create'])->name('payment.create');
        Route::post('/{carListing}/payment', [ListingPaymentController::class, 'store'])->name('payment.store');
        Route::get('/{carListing}', [CarListingController::class, 'show'])->name('show');
        Route::patch('/{carListing}/close', [CarListingController::class, 'close'])->name('close');
    });

    Route::prefix('/car')->group(function () {
        Route::get('/watchlist', [CarController::class, 'watchlist'])->name('car.watchlist');
        Route::get('/', [CarController::class, 'index'])->name('car.index');
        Route::get('/create', [CarController::class, 'create'])->name('car.create');
        Route::post('', [CarController::class, 'store'])->name('car.store');
        Route::get('/{car}/edit', [CarController::class, 'edit'])->name('car.edit')->can('edit', 'car');
        Route::put('/update/{car}', [CarController::class, 'update'])->name('car.update')->can('edit', 'car');
        Route::delete('/{car}', [CarController::class, 'destroy'])->name('car.destroy')->can('delete', 'car');
    });

    Route::prefix('dealer/profile')->name('dealer.profile.')->group(function () {
        Route::get('/apply', [DealerProfileController::class, 'create'])->name('create');
        Route::post('/', [DealerProfileController::class, 'store'])->name('store');
        Route::get('/', [DealerProfileController::class, 'show'])->name('show');
        Route::get('/edit/{dealerProfile}', [DealerProfileController::class, 'edit'])->name('edit');
        Route::put('/{dealerProfile}', [DealerProfileController::class, 'update'])->name('update');
    });

    Route::middleware(['role:dealer'])->prefix('dealer')->name('dealer.')->group(function () {
        Route::get('/portal', [DealerPortalController::class, 'index'])->name('portal.index')
            ->middleware('dealer.approved');

        Route::middleware('dealer.approved')->prefix('bidding')->name('bidding.')->group(function () {
            Route::get('/', [BiddingMarketplaceController::class, 'index'])->name('index');
            Route::get('/my-bids', [DealerCarBidController::class, 'index'])->name('my-bids');
            Route::get('/listings/{carListing}', [BiddingMarketplaceController::class, 'show'])->name('show');
            Route::post('/listings/{carListing}/bids', [DealerCarBidController::class, 'store'])->name('bids.store');
            Route::get('/bids/{carBid}/edit', [DealerCarBidController::class, 'edit'])->name('bids.edit');
            Route::put('/bids/{carBid}', [DealerCarBidController::class, 'update'])->name('bids.update');
            Route::patch('/bids/{carBid}/withdraw', [DealerCarBidController::class, 'withdraw'])->name('bids.withdraw');
        });

        Route::middleware('dealer.approved')->prefix('advertisement-offers')->name('advertisement-offers.')->group(function () {
            Route::get('/', [AdvertisementOffersMarketplaceController::class, 'index'])->name('index');
            Route::get('/my-offers', [DealerListingOfferController::class, 'index'])->name('my-offers');
            Route::get('/listings/{carListing}', [AdvertisementOffersMarketplaceController::class, 'show'])->name('show');
            Route::post('/listings/{carListing}/offers', [DealerListingOfferController::class, 'store'])->name('offers.store');
            Route::get('/offers/{listingOffer}/edit', [DealerListingOfferController::class, 'edit'])->name('offers.edit');
            Route::put('/offers/{listingOffer}', [DealerListingOfferController::class, 'update'])->name('offers.update');
            Route::patch('/offers/{listingOffer}/withdraw', [DealerListingOfferController::class, 'withdraw'])->name('offers.withdraw');
        });
    });

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/dealers', [AdminDealerProfileController::class, 'index'])->name('dealers.index');
        Route::patch('/dealers/{dealerProfile}/approve', [AdminDealerProfileController::class, 'approve'])->name('dealers.approve');
        Route::patch('/dealers/{dealerProfile}/reject', [AdminDealerProfileController::class, 'reject'])->name('dealers.reject');

        Route::get('/payments', [AdminListingPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{listingPayment}', [AdminListingPaymentController::class, 'show'])->name('payments.show');
        Route::patch('/payments/{listingPayment}/verify', [AdminListingPaymentController::class, 'verify'])->name('payments.verify');
        Route::patch('/payments/{listingPayment}/reject', [AdminListingPaymentController::class, 'reject'])->name('payments.reject');
        Route::get('/payments/{listingPayment}/proof', [AdminListingPaymentController::class, 'proof'])->name('payments.proof');

        Route::get('/packages', [AdminAdvertisementPackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/create', [AdminAdvertisementPackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [AdminAdvertisementPackageController::class, 'store'])->name('packages.store');
        Route::get('/packages/{advertisementPackage}/edit', [AdminAdvertisementPackageController::class, 'edit'])->name('packages.edit');
        Route::put('/packages/{advertisementPackage}', [AdminAdvertisementPackageController::class, 'update'])->name('packages.update');

        Route::get('/bank-accounts', [AdminBankAccountController::class, 'index'])->name('bank-accounts.index');
        Route::get('/bank-accounts/create', [AdminBankAccountController::class, 'create'])->name('bank-accounts.create');
        Route::post('/bank-accounts', [AdminBankAccountController::class, 'store'])->name('bank-accounts.store');
        Route::get('/bank-accounts/{bankAccount}/edit', [AdminBankAccountController::class, 'edit'])->name('bank-accounts.edit');
        Route::put('/bank-accounts/{bankAccount}', [AdminBankAccountController::class, 'update'])->name('bank-accounts.update');
    });
});

// Public car detail — after /car/create, /car/watchlist, etc. so "create" is not treated as an ID
Route::get('car/{car}', [CarController::class, 'show'])->name('car.show');