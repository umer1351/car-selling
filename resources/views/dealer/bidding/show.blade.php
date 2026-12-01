<x-app-layout title="Bidding detail">
    <div class="p-4 xl:px-12 py-4 max-w-3xl mx-auto space-y-4">
        @if (session('success'))
            <p class="theme-card p-4 text-accent text-sm">{{ session('success') }}</p>
        @endif
        <article class="theme-card p-6 space-y-4">
            @if ($listing->car->primaryImage)
                <img src="{{ asset('storage/'.$listing->car->primaryImage->image_path) }}" class="w-full max-h-64 object-cover rounded-lg border border-surface-border" alt="">
            @endif
            <header class="space-y-2">
                <x-posted-by :dealer="false" />
                <h1 class="text-2xl font-bold text-content-primary">{{ $listing->car->year }} {{ $listing->car->maker->name }} {{ $listing->car->model->name }}</h1>
                <p class="text-content-secondary text-sm">{{ $listing->car->city->name ?? '' }}</p>
            </header>
            <dl class="grid gap-2 text-sm">
                <div class="flex justify-between"><dt class="text-content-secondary">Listed price</dt><dd class="text-accent font-semibold">${{ number_format($listing->car->price) }}</dd></div>
                <div class="flex justify-between"><dt class="text-content-secondary">Bidding closes</dt><dd>{{ $listing->ends_at?->format('d-m-Y H:i') }}</dd></div>
            </dl>
            @if ($myBid)
                <section class="bg-surface-elevated rounded-lg p-4 space-y-2">
                    <p class="font-medium text-content-primary">Your offer</p>
                    <p class="text-accent text-xl font-bold">${{ number_format($myBid->amount) }}</p>
                    <x-bid-status-badge :status="$myBid->status" />
                    @if ($myBid->status->isMutable() && $acceptsBids)
                        <div class="flex gap-2 flex-wrap pt-2">
                            <a href="{{ route('dealer.bidding.bids.edit', $myBid) }}" class="btn-outline-accent inline-flex px-4 py-2 rounded-md text-sm">Edit offer</a>
                            <form method="POST" action="{{ route('dealer.bidding.bids.withdraw', $myBid) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-red-400 text-sm px-4 py-2">Withdraw</button>
                            </form>
                        </div>
                    @endif
                </section>
            @elseif ($acceptsBids)
                <form method="POST" action="{{ route('dealer.bidding.bids.store', $listing) }}" class="space-y-3 border-t border-surface-border pt-4">
                    @csrf
                    <x-input-field name="amount" type="number" label="Your offer ($)" labelClass="font-medium" placeholder="Amount" :value="old('amount')" />
                    <div>
                        <label for="message" class="theme-label">Message (optional)</label>
                        <textarea name="message" id="message" rows="3" class="theme-textarea">{{ old('message') }}</textarea>
                    </div>
                    <x-button type="submit" title="Submit offer" />
                </form>
            @else
                <p class="text-content-secondary text-sm">This listing is not accepting new offers.</p>
            @endif
            <x-admin-contact intent="bid" />
        </article>
    </div>
</x-app-layout>