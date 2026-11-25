<table class="w-full text-sm">
    <thead class="text-xs uppercase text-content-secondary">
        <tr>
            <th class="text-left py-2">Vehicle</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($paginator as $row)
            <tr class="border-t border-surface-border">
                <td class="py-2">{{ $row->listing->car->year }} {{ $row->listing->car->maker->name ?? '' }}</td>
                <td class="text-center text-accent">PKR {{ number_format($row->amount) }}</td>
                <td class="text-center capitalize">{{ $row->status->label() }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $paginator->links('pagination') }}