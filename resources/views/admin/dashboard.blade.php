<x-app-layout title="Admin dashboard">
    <div class="p-4 xl:px-12 py-4 max-w-screen-2xl mx-auto space-y-6">
        <h1 class="text-3xl font-bold text-content-primary">Admin dashboard</h1>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            @foreach ([
                'Total users' => $users_total,
                'Customers' => $customers,
                'Dealers' => $dealers,
                'Pending dealer apps' => $pending_dealers,
                'Cars' => $cars_total,
                'Active advertisements' => $active_ads,
                'Active bidding' => $active_bidding,
                'Pending payments' => $pending_payments,
                'Verified payments' => $verified_payments,
                'Rejected payments' => $rejected_payments,
            ] as $label => $value)
                <div class="theme-card p-4">
                    <p class="text-content-secondary">{{ $label }}</p>
                    <p class="text-2xl font-bold text-content-primary">{{ $value }}</p>
                </div>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dealers.index') }}" class="btn-outline-accent px-4 py-2 rounded-md text-sm">Dealers</a>
            <a href="{{ route('admin.payments.index') }}" class="btn-outline-accent px-4 py-2 rounded-md text-sm">Payments</a>
            <a href="{{ route('admin.packages.index') }}" class="btn-outline-accent px-4 py-2 rounded-md text-sm">Packages</a>
            <a href="{{ route('admin.bank-accounts.index') }}" class="btn-outline-accent px-4 py-2 rounded-md text-sm">Bank accounts</a>
        </div>
        <div class="grid lg:grid-cols-2 gap-4">
            <section class="theme-card p-4">
                <h2 class="font-semibold mb-3">Recent registrations</h2>
                <ul class="text-sm space-y-2">
                    @foreach ($recent_users as $user)
                        <li class="flex justify-between"><span>{{ $user->name }}</span><span class="text-content-secondary capitalize">{{ $user->role->value }}</span></li>
                    @endforeach
                </ul>
            </section>
            <section class="theme-card p-4">
                <h2 class="font-semibold mb-3">Recent payments</h2>
                <ul class="text-sm space-y-2">
                    @foreach ($recent_payments as $payment)
                        <li class="flex justify-between gap-2">
                            <span>{{ $payment->payer->name }}</span>
                            <span class="capitalize">{{ $payment->status->label() }}</span>
                            <a href="{{ route('admin.payments.show', $payment) }}" class="theme-link text-xs">Review</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
</x-app-layout>