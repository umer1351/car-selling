<x-app-layout title="Received dealer offers">
    <div class="p-4 xl:px-12 py-4 max-w-4xl mx-auto space-y-4">
        @if (session('success'))
            <p class="theme-card p-4 text-accent text-sm">{{ session('success') }}</p>
        @endif
        <header class="theme-card p-6">
            <p class="text-sm text-content-secondary uppercase">Advertisement offers</p>
            <h1 class="text-2xl font-bold text-content-primary">{{ $carListing->car->year }} {{ $carListing->car->maker->name }} {{ $carListing->car->model->name }}</h1>
            <p class="text-content-secondary text-sm mt-1">List price PKR {{ number_format($carListing->car->price) }}
                @if ($carListing->ends_at)
                    · Expires {{ $carListing->ends_at->format('d-m-Y H:i') }}
                @endif
            </p>
            @if ($carListing->car->primaryImage)
                <img src="{{ asset('storage/'.$carListing->car->primaryImage->image_path) }}" class="mt-4 max-h-48 rounded-lg border border-surface-border" alt="">
            @endif
        </header>
        <div class="overflow-x-auto">
            <table class="w-full text-sm theme-card">
                <thead class="bg-surface-elevated text-content-primary text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 border-b border-surface-border text-left">Dealer</th>
                        <th class="px-4 py-3 border-b border-surface-border">Offer</th>
                        <th class="px-4 py-3 border-b border-surface-border">Date</th>
                        <th class="px-4 py-3 border-b border-surface-border">Status</th>
                        <th class="px-4 py-3 border-b border-surface-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($offers as $offer)
                        <tr class="border-b border-surface-border {{ $offer->status->value === 'accepted' ? 'bg-green-950/20' : '' }}">
                            <td class="px-4 py-3">
                                <p class="font-medium text-content-primary">{{ $offer->dealer->dealerProfile->business_name ?? $offer->dealer->name }}</p>
                                <p class="text-xs text-content-secondary">{{ $offer->dealer->dealerProfile->business_email ?? $offer->dealer->email }}</p>
                            </td>
                            <td class="px-4 py-3 text-accent font-bold text-lg">PKR {{ number_format($offer->amount) }}</td>
                            <td class="px-4 py-3 text-content-secondary">{{ $offer->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3"><x-offer-status-badge :status="$offer->status" /></td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                @can('accept', $offer)
                                    <form action="{{ route('listings.offers.accept', [$carListing, $offer]) }}" method="POST" class="inline" onsubmit="return confirm('Accept this offer? Other pending offers will be rejected. The advertisement stays active.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="theme-link text-sm">Accept</button>
                                    </form>
                                @endcan
                                @can('reject', $offer)
                                    <form action="{{ route('listings.offers.reject', [$carListing, $offer]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-400 text-sm">Reject</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                        @if ($offer->message)
                            <tr class="border-b border-surface-border bg-surface-elevated/30">
                                <td colspan="5" class="px-4 py-2 text-content-secondary text-xs italic">{{ $offer->message }}</td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-content-secondary">No dealer offers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $offers->links('pagination') }}
        </div>
        <a href="{{ route('listings.show', $carListing) }}" class="theme-link text-sm">Back to listing</a>
    </div>
</x-app-layout>