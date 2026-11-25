<?php

namespace App\Http\Controllers;

use App\Enums\DealerVerificationStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreDealerProfileRequest;
use App\Http\Requests\UpdateDealerProfileRequest;
use App\Models\DealerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DealerProfileController extends Controller
{
    public function create(): View
    {
        $this->authorize('create', DealerProfile::class);

        return view('dealer.profile.create');
    }

    public function store(StoreDealerProfileRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $user = $request->user();

            $profile = $user->dealerProfile()->make($request->validated());
            $profile->verification_status = DealerVerificationStatus::Pending;
            $profile->save();

            $user->forceFill(['role' => UserRole::Dealer])->save();
        });

        return redirect()
            ->route('dealer.profile.show')
            ->with('success', 'Dealer application submitted. An administrator will review your profile.');
    }

    public function show(): View|RedirectResponse
    {
        $profile = request()->user()->dealerProfile;

        if ($profile === null) {
            if (request()->user()->isCustomer()) {
                return redirect()->route('dealer.profile.create');
            }

            abort(404);
        }

        $this->authorize('view', $profile);

        return view('dealer.profile.show', compact('profile'));
    }

    public function edit(DealerProfile $dealerProfile): View
    {
        $this->authorize('update', $dealerProfile);

        return view('dealer.profile.edit', ['profile' => $dealerProfile]);
    }

    public function update(UpdateDealerProfileRequest $request, DealerProfile $dealerProfile): RedirectResponse
    {
        $dealerProfile->update($request->validated());

        if ($dealerProfile->verification_status === DealerVerificationStatus::Rejected) {
            $dealerProfile->forceFill(['verification_status' => DealerVerificationStatus::Pending])->save();
        }

        return redirect()
            ->route('dealer.profile.show')
            ->with('success', 'Dealer profile updated.');
    }
}