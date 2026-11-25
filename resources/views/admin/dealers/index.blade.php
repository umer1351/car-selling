<x-app-layout title="Dealer management">
    <div class="p-4 xl:px-12 py-4">
        <x-layouts.main-layout title="Dealer applications">
            @if (session('success'))
                <p class="px-4 pt-4 text-accent text-sm">{{ session('success') }}</p>
            @endif
            <div class="p-4 overflow-x-auto">
                <table class="w-full text-sm text-left text-content-secondary theme-card">
                    <thead class="text-xs uppercase text-content-primary bg-surface-elevated">
                        <tr>
                            <th class="px-4 py-3 border-b border-surface-border">Business</th>
                            <th class="px-4 py-3 border-b border-surface-border">Dealer account</th>
                            <th class="px-4 py-3 border-b border-surface-border">Status</th>
                            <th class="px-4 py-3 border-b border-surface-border text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($profiles as $profile)
                            <tr class="border-b border-surface-border hover:bg-surface-elevated/40">
                                <td class="px-4 py-3 text-content-primary">
                                    <p class="font-medium">{{ $profile->business_name }}</p>
                                    <p class="text-xs text-content-secondary">{{ $profile->business_email }}</p>
                                </td>
                                <td class="px-4 py-3">{{ $profile->user->name }}</td>
                                <td class="px-4 py-3 capitalize">{{ $profile->verification_status->label() }}</td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    @if ($profile->verification_status->value !== 'approved')
                                        <form action="{{ route('admin.dealers.approve', $profile) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="theme-link text-sm">Approve</button>
                                        </form>
                                    @endif
                                    @if ($profile->verification_status->value !== 'rejected')
                                        <form action="{{ route('admin.dealers.reject', $profile) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Reject</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center text-content-secondary">No dealer profiles yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $profiles->links('pagination') }}
            </div>
        </x-layouts.main-layout>
    </div>
</x-app-layout>