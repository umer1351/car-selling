<?php

namespace App\Http\Controllers;

use App\Enums\DealerVerificationStatus;
use App\Enums\UserRole;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = $request->resolvedRole();
        $message = 'Account created. Please verify your email, then log in.';

        DB::transaction(function () use ($validated, $role, &$message) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'role' => $role,
            ]);

            if ($role === UserRole::Dealer) {
                $profile = $user->dealerProfile()->make([
                    'business_name' => $validated['business_name'],
                    'contact_person' => $validated['contact_person'],
                    'business_phone' => $validated['business_phone'],
                    'business_email' => $validated['business_email'],
                    'business_address' => $validated['business_address'],
                    'city_id' => $validated['city_id'] ?? null,
                    'description' => $validated['description'] ?? null,
                ]);
                $profile->verification_status = DealerVerificationStatus::Pending;
                $profile->save();

                $message = 'Dealer account created. Verify your email, then sign in. Your business profile is pending administrator approval.';
            }

            $user->sendEmailVerificationNotification();
        });

        return redirect(route('login'))->with('registration_message', $message);
    }
}