<x-app-layout title="Bank accounts">
    <div class="p-4 xl:px-12 py-4">
        <x-layouts.main-layout title="Bank accounts">
            @if (session('success'))
                <p class="px-4 pt-4 text-accent text-sm">{{ session('success') }}</p>
            @endif
            <p class="px-4 pb-2">
                <a href="{{ route('admin.bank-accounts.create') }}" class="btn-primary inline-flex !w-auto px-4 py-2 rounded-md text-sm">Add account</a>
            </p>
            <div class="p-4 overflow-x-auto">
                <table class="w-full text-sm theme-card">
                    <thead class="text-xs uppercase bg-surface-elevated text-content-primary">
                        <tr>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Bank</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Title</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Account</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Active</th>
                            <th class="px-4 py-3 border-b border-surface-border text-right">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $account)
                            <tr class="border-b border-surface-border">
                                <td class="px-4 py-3 text-content-primary">{{ $account->bank_name }}</td>
                                <td class="px-4 py-3">{{ $account->account_title }}</td>
                                <td class="px-4 py-3">{{ $account->account_number }}</td>
                                <td class="px-4 py-3">{{ $account->is_active ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.bank-accounts.edit', $account) }}" class="theme-link text-sm">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $accounts->links() }}</div>
            </div>
        </x-layouts.main-layout>
    </div>
</x-app-layout>