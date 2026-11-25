<x-app-layout title="Pending payments">
    <div class="p-4 xl:px-12 py-4">
        <x-layouts.main-layout title="Pending advertisement payments">
            @if (session('success'))
                <p class="px-4 pt-4 text-accent text-sm">{{ session('success') }}</p>
            @endif
            <div class="p-4 overflow-x-auto">
                <table class="w-full text-sm text-left text-content-secondary theme-card">
                    <thead class="text-xs uppercase text-content-primary bg-surface-elevated">
                        <tr>
                            <th class="px-4 py-3 border-b border-surface-border">Listing</th>
                            <th class="px-4 py-3 border-b border-surface-border">Payer</th>
                            <th class="px-4 py-3 border-b border-surface-border">Amount</th>
                            <th class="px-4 py-3 border-b border-surface-border">Reference</th>
                            <th class="px-4 py-3 border-b border-surface-border text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr class="border-b border-surface-border hover:bg-surface-elevated/40">
                                <td class="px-4 py-3 text-content-primary">
                                    #{{ $payment->listing->id }} — {{ $payment->listing->car->maker->name }} {{ $payment->listing->car->model->name }}
                                </td>
                                <td class="px-4 py-3">{{ $payment->payer->name }}</td>
                                <td class="px-4 py-3">PKR {{ number_format($payment->amount) }}</td>
                                <td class="px-4 py-3">{{ $payment->transaction_reference }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="theme-link text-sm">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-content-secondary">No pending payments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $payments->links() }}</div>
            </div>
        </x-layouts.main-layout>
    </div>
</x-app-layout>