<x-app-layout title="Received offers">
    <div class="p-4 xl:px-12 py-4 max-w-4xl mx-auto space-y-4">
        @if (session('success'))
            <p class="theme-card p-4 text-accent text-sm">{{ session('success') }}</p>
        @endif
        <header class="theme-card p-6">
            <p class="text-sm text-content-secondary uppercase">Received dealer offers</p>
            <h1 class="text-2xl font-bold text-content-primary">{{ $carListing->car->year }} {{ $carListing->car->maker->name }} {{ $carListing->car->model->name }}</h1>
            <p class="text-content-secondary text-sm mt-1">List price ${{ number_format($carListing->car->price) }} · Closes {{ $carListing->ends_at?->format('d-m-Y H:i') }}</p>
            <p class="text-content-secondary text-sm mt-2">Dealer contact details stay hidden. Harry's Auto Hub contacts the dealer and closes the deal. Email {{ config('harrys.email') }} or call {{ config('harrys.phone') }}.</p>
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
                    @forelse ($bids as $bid)
                        <tr class="border-b border-surface-border {{ $bid->status->value === 'accepted' ? 'bg-green-950/20' : '' }}">
                            <td class="px-4 py-3">
                                <p class="font-medium text-content-primary">Dealer bid</p>
                            </td>
                            <td class="px-4 py-3 text-accent font-bold text-lg">${{ number_format($bid->amount) }}</td>
                            <td class="px-4 py-3 text-content-secondary">{{ $bid->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3"><x-bid-status-badge :status="$bid->status" /></td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                @can('accept', $bid)
                                    <form action="{{ route('listings.bids.accept', [$carListing, $bid]) }}" method="POST" class="inline" onsubmit="return confirm('Accept this offer? Bidding will close and other pending offers will be rejected.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="theme-link text-sm">Accept</button>
                                    </form>
                                @endcan
                                @can('reject', $bid)
                                    <form action="{{ route('listings.bids.reject', [$carListing, $bid]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-400 text-sm">Reject</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                        @if ($bid->message)
                            <tr class="border-b border-surface-border bg-surface-elevated/30">
                                <td colspan="5" class="px-4 py-2 text-content-secondary text-xs italic">{{ $bid->message }}</td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-content-secondary">No dealer offers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $bids->links('pagination') }}
        </div>
        @can('close', $carListing)
            @if ($carListing->status->value === 'active')
                <form method="POST" action="{{ route('listings.close', $carListing) }}" class="text-right" onsubmit="return confirm('Close bidding without accepting an offer?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-content-secondary hover:text-red-400 text-sm">Close bidding</button>
                </form>
            @endif
        @endcan
    </div>
</x-app-layout>