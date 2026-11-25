<x-app-layout title="My advertisement offers">
    <div class="p-4 xl:px-12 py-4">
        <div class="flex flex-wrap justify-between gap-3 mb-4">
            <h1 class="text-3xl font-bold text-content-primary">My advertisement offers</h1>
            <a href="{{ route('dealer.advertisement-offers.index') }}" class="btn-outline-accent inline-flex px-5 py-2 rounded-md text-sm">Browse advertisements</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm theme-card">
                <thead class="bg-surface-elevated text-content-primary text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 border-b border-surface-border text-left">Vehicle</th>
                        <th class="px-4 py-3 border-b border-surface-border">Offer</th>
                        <th class="px-4 py-3 border-b border-surface-border">Submitted</th>
                        <th class="px-4 py-3 border-b border-surface-border">Status</th>
                        <th class="px-4 py-3 border-b border-surface-border text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($offers as $offer)
                        <tr class="border-b border-surface-border hover:bg-surface-elevated/40">
                            <td class="px-4 py-3 text-content-primary">
                                {{ $offer->listing->car->year }} {{ $offer->listing->car->maker->name }} {{ $offer->listing->car->model->name }}
                            </td>
                            <td class="px-4 py-3 text-center text-accent font-semibold">PKR {{ number_format($offer->amount) }}</td>
                            <td class="px-4 py-3 text-center text-content-secondary">{{ $offer->created_at->format('d-m-Y') }}</td>
                            <td class="px-4 py-3 text-center"><x-offer-status-badge :status="$offer->status" /></td>
                            <td class="px-4 py-3 text-right">
                                @if ($offer->status->isMutable())
                                    <a href="{{ route('dealer.advertisement-offers.offers.edit', $offer) }}" class="theme-link text-sm">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-content-secondary">You have not submitted any offers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $offers->links('pagination') }}
        </div>
    </div>
</x-app-layout>