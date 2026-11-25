<table class="w-full text-sm">
    <thead class="text-xs uppercase text-content-secondary">
        <tr>
            <th class="text-left py-2">Dealer</th>
            <th>{{ $amountLabel }}</th>
            <th>Status</th>
            <th class="text-right">Listing</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $row)
            <tr class="border-t border-surface-border">
                <td class="py-2">{{ $row->dealer->dealerProfile->business_name ?? $row->dealer->name }}</td>
                <td class="text-center text-accent">PKR {{ number_format($row->amount) }}</td>
                <td class="text-center capitalize">{{ $row->status->label() }}</td>
                <td class="text-right"><a class="theme-link text-xs" href="{{ route('listings.show', $row->listing) }}">#{{ $row->listing_id }}</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="py-4 text-content-secondary text-center">Nothing yet.</td></tr>
        @endforelse
    </tbody>
</table>