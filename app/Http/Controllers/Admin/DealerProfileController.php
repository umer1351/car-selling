<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DealerVerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\DealerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealerProfileController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', DealerProfile::class);

        $profiles = DealerProfile::query()
            ->with(['user', 'city'])
            ->orderByRaw("CASE verification_status WHEN 'pending' THEN 0 WHEN 'rejected' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15);

        return view('admin.dealers.index', compact('profiles'));
    }

    public function approve(DealerProfile $dealerProfile): RedirectResponse
    {
        $this->authorize('updateVerification', $dealerProfile);

        $dealerProfile->forceFill([
            'verification_status' => DealerVerificationStatus::Approved,
        ])->save();

        return back()->with('success', 'Dealer approved.');
    }

    public function reject(DealerProfile $dealerProfile): RedirectResponse
    {
        $this->authorize('updateVerification', $dealerProfile);

        $dealerProfile->forceFill([
            'verification_status' => DealerVerificationStatus::Rejected,
        ])->save();

        return back()->with('success', 'Dealer application rejected.');
    }
}