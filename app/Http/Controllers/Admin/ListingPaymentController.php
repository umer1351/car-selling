<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectListingPaymentRequest;
use App\Enums\ListingPaymentStatus;
use App\Models\ListingPayment;
use App\Services\AdvertisementPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListingPaymentController extends Controller
{
    public function __construct(
        private readonly AdvertisementPaymentService $paymentService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAnyAdmin', ListingPayment::class);

        $payments = ListingPayment::query()
            ->where('status', ListingPaymentStatus::Pending)
            ->with(['listing.car.maker', 'listing.car.model', 'payer', 'package'])
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function show(ListingPayment $listingPayment): View
    {
        $this->authorize('view', $listingPayment);

        $listingPayment->load([
            'listing.car.maker',
            'listing.car.model',
            'listing.car.owner',
            'payer',
            'package',
            'verifiedBy',
            'rejectedBy',
        ]);

        return view('admin.payments.show', ['payment' => $listingPayment]);
    }

    public function verify(ListingPayment $listingPayment): RedirectResponse
    {
        $this->authorize('verify', $listingPayment);

        $this->paymentService->verifyPayment(auth()->user(), $listingPayment);

        return back()->with('success', 'Payment verified and listing activated.');
    }

    public function reject(RejectListingPaymentRequest $request, ListingPayment $listingPayment): RedirectResponse
    {
        $this->paymentService->rejectPayment(
            $request->user(),
            $listingPayment,
            $request->validated('rejection_reason')
        );

        return back()->with('success', 'Payment rejected.');
    }

    public function proof(ListingPayment $listingPayment): StreamedResponse
    {
        $this->authorize('viewProof', $listingPayment);

        abort_unless(Storage::disk('local')->exists($listingPayment->proof_path), 404);

        return Storage::disk('local')->response($listingPayment->proof_path);
    }
}