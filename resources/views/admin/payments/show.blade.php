<x-app-layout title="Payment review">
    <div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto space-y-4">
        @if (session('success'))
            <p class="theme-card p-4 text-accent text-sm">{{ session('success') }}</p>
        @endif
        <article class="theme-card p-6 space-y-4 text-sm">
            <header class="flex justify-between gap-3 flex-wrap">
                <div>
                    <h1 class="text-2xl font-bold text-content-primary">Payment #{{ $payment->id }}</h1>
                    <p class="text-content-secondary capitalize">{{ $payment->status->label() }}</p>
                </div>
                <a href="{{ route('admin.payments.index') }}" class="theme-link text-sm">All pending</a>
            </header>
            <dl class="grid gap-2">
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Listing</dt>
                    <dd class="text-content-primary">#{{ $payment->listing->id }} — {{ $payment->listing->car->year }} {{ $payment->listing->car->maker->name }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Payer</dt>
                    <dd class="text-content-primary">{{ $payment->payer->name }} ({{ $payment->payer->email }})</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Package</dt>
                    <dd class="text-content-primary">{{ $payment->package->name }} ({{ $payment->package->duration_days }} days)</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Amount</dt>
                    <dd class="text-content-primary">PKR {{ number_format($payment->amount) }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-content-secondary">Reference</dt>
                    <dd class="text-content-primary">{{ $payment->transaction_reference }}</dd>
                </div>
            </dl>
            <p>
                <a href="{{ route('admin.payments.proof', $payment) }}" class="btn-outline-accent inline-flex px-4 py-2 rounded-md text-sm" target="_blank" rel="noopener">View proof</a>
            </p>
            @if ($payment->isPending())
                <div class="flex flex-wrap gap-3 pt-4 border-t border-surface-border">
                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-primary !w-auto px-5 py-2 rounded-md text-sm">Verify payment</button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="flex-1 min-w-[200px] space-y-2">
                        @csrf
                        @method('PATCH')
                        <label for="rejection_reason" class="theme-label">Rejection reason</label>
                        <input type="text" name="rejection_reason" id="rejection_reason" class="theme-input" required maxlength="500">
                        @error('rejection_reason')
                            <span class="text-red-400 text-xs">{{ $message }}</span>
                        @enderror
                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-medium">Reject payment</button>
                    </form>
                </div>
            @endif
        </article>
    </div>
</x-app-layout>