<x-app-layout title="My listings">
    <div class="p-4 xl:px-12 py-4">
        <x-layouts.main-layout title="My Listings">
            <div class="p-4 flex flex-wrap justify-between items-center gap-3">
                <p class="text-content-secondary text-sm">Bidding and advertisement listings share the same vehicle — no duplicate cars required.</p>
                <a href="{{ route('listings.choose') }}" class="btn-primary inline-flex items-center justify-center px-5 py-2 rounded-md text-sm w-auto">New listing</a>
            </div>
            <div class="p-4 overflow-x-auto">
                <table class="w-full text-sm theme-card">
                    <thead class="text-xs uppercase text-content-primary bg-surface-elevated">
                        <tr>
                            <th class="px-4 py-3 border-b border-surface-border">Car</th>
                            <th class="px-4 py-3 border-b border-surface-border">Type</th>
                            <th class="px-4 py-3 border-b border-surface-border">Status</th>
                            <th class="px-4 py-3 border-b border-surface-border">Ends</th>
                            <th class="px-4 py-3 border-b border-surface-border text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-content-secondary">
                        @forelse ($listings as $listing)
                            <tr class="border-b border-surface-border hover:bg-surface-elevated/40">
                                <td class="px-4 py-3 text-content-primary">
                                    {{ $listing->car->year }} {{ $listing->car->maker->name }} {{ $listing->car->model->name }}
                                </td>
                                <td class="px-4 py-3 capitalize">{{ $listing->listing_type->label() }}</td>
                                <td class="px-4 py-3">{{ $listing->status->label() }}</td>
                                <td class="px-4 py-3">{{ $listing->ends_at?->format('d-m-Y H:i') ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('listings.show', $listing) }}" class="theme-link text-sm">Details</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center">
                                    No listings yet.
                                    <a href="{{ route('listings.choose') }}" class="theme-link">Create one</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $listings->links('pagination') }}
            </div>
        </x-layouts.main-layout>
    </div>
</x-app-layout>