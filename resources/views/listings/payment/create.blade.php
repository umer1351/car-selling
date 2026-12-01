<x-app-layout title="Pay for advertisement">
    <div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto space-y-4">
        <section class="theme-card p-6 space-y-4">
            <div>
                <h1 class="text-2xl font-bold text-content-primary">Bank transfer payment</h1>
                <p class="text-content-secondary text-sm mt-1">
                    {{ $listing->car->year }} {{ $listing->car->maker->name }} {{ $listing->car->model->name }}
                </p>
            </div>
            @if ($packages->isEmpty() || $bankAccounts->isEmpty())
                <p class="text-amber-300 text-sm">Packages or bank details are not configured yet. Contact support.</p>
            @else
                <form method="POST" action="{{ route('listings.payment.store', $listing) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label for="advertisement_package_id" class="theme-label font-medium">Advertisement package</label>
                        <select name="advertisement_package_id" id="advertisement_package_id" class="theme-input" required>
                            <option value="" hidden selected>Select package</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" @selected(old('advertisement_package_id') == $package->id)>
                                    {{ $package->name }} — AED {{ number_format($package->price) }} · {{ $package->slots }} cars / {{ $package->duration_days }} days
                                </option>
                            @endforeach
                        </select>
                        @error('advertisement_package_id')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="theme-card border border-surface-border p-4 space-y-2 text-sm">
                        <p class="font-medium text-content-primary">Transfer to</p>
                        @foreach ($bankAccounts as $account)
                            <div class="border-t border-surface-border pt-2 first:border-0 first:pt-0">
                                <p class="text-content-primary">{{ $account->bank_name }}</p>
                                <p class="text-content-secondary">Title: {{ $account->account_title }}</p>
                                <p class="text-content-secondary">Account: {{ $account->account_number }}</p>
                                @if ($account->instructions)
                                    <p class="text-content-secondary text-xs mt-1">{{ $account->instructions }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div>
                        <label for="transaction_reference" class="theme-label font-medium">Transaction reference</label>
                        <input type="text" name="transaction_reference" id="transaction_reference" class="theme-input"
                            value="{{ old('transaction_reference') }}" required maxlength="100">
                        @error('transaction_reference')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="proof" class="theme-label font-medium">Proof of payment (JPG, PNG or PDF, max 5MB)</label>
                        <input type="file" name="proof" id="proof" class="theme-input" accept=".jpg,.jpeg,.png,.pdf" required>
                        @error('proof')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                        @error('listing')
                            <span class="text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex gap-3 flex-wrap">
                        <x-button type="submit" title="Submit payment" />
                        <a href="{{ route('listings.show', $listing) }}" class="btn-outline-accent inline-flex items-center px-5 py-3 rounded-md text-sm">Back</a>
                    </div>
                </form>
            @endif
        </section>
        @if ($payments->isNotEmpty())
            <section class="theme-card p-6 space-y-3">
                <h2 class="text-lg font-semibold text-content-primary">Payment history</h2>
                <ul class="divide-y divide-surface-border text-sm">
                    @foreach ($payments as $payment)
                        <li class="py-3 flex flex-wrap justify-between gap-2">
                            <div>
                                <p class="text-content-primary">{{ $payment->package->name }} — AED {{ number_format($payment->amount) }}</p>
                                <p class="text-content-secondary text-xs">Ref: {{ $payment->transaction_reference }} · {{ $payment->created_at->format('d-m-Y H:i') }}</p>
                                @if ($payment->rejection_reason)
                                    <p class="text-red-400 text-xs mt-1">Reason: {{ $payment->rejection_reason }}</p>
                                @endif
                            </div>
                            <span class="capitalize theme-badge border text-xs">{{ $payment->status->label() }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>