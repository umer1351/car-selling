<?php

namespace App\Http\Controllers;

use App\Models\AdvertisementPackage;
use App\Models\BankAccount;
use App\Models\CarListing;
use App\Http\Requests\StoreListingPaymentRequest;
use App\Services\AdvertisementPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ListingPaymentController extends Controller
{
    public function __construct(
        private readonly AdvertisementPaymentService $paymentService
    ) {}

    public function create(CarListing $carListing): View
    {
        $this->authorize('submitPayment', $carListing);

        $carListing->load(['car.maker', 'car.model', 'payments' => fn ($q) => $q->latest()]);

        $packages = AdvertisementPackage::query()->active()->orderBy('price')->get();
        $bankAccounts = BankAccount::query()->active()->orderBy('bank_name')->get();

        return view('listings.payment.create', [
            'listing' => $carListing,
            'packages' => $packages,
            'bankAccounts' => $bankAccounts,
            'payments' => $carListing->payments,
        ]);
    }

    public function store(StoreListingPaymentRequest $request, CarListing $carListing): RedirectResponse
    {
        $package = AdvertisementPackage::query()->findOrFail($request->validated('advertisement_package_id'));

        $payment = $this->paymentService->submitPayment(
            $request->user(),
            $carListing,
            $package,
            $request->validated('transaction_reference'),
            $request->file('proof')
        );

        return redirect()
            ->route('listings.show', $carListing)
            ->with('success', 'Payment submitted. Reference '.$payment->transaction_reference.' is pending admin verification.');
    }
}