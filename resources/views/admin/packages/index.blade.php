<x-app-layout title="Advertisement packages">
    <div class="p-4 xl:px-12 py-4">
        <x-layouts.main-layout title="Advertisement packages">
            @if (session('success'))
                <p class="px-4 pt-4 text-accent text-sm">{{ session('success') }}</p>
            @endif
            <p class="px-4 pb-2">
                <a href="{{ route('admin.packages.create') }}" class="btn-primary inline-flex !w-auto px-4 py-2 rounded-md text-sm">New package</a>
            </p>
            <div class="p-4 overflow-x-auto">
                <table class="w-full text-sm theme-card">
                    <thead class="text-xs uppercase bg-surface-elevated text-content-primary">
                        <tr>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Name</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Price (AED)</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Cars</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Days</th>
                            <th class="px-4 py-3 border-b border-surface-border text-left">Active</th>
                            <th class="px-4 py-3 border-b border-surface-border text-right">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr class="border-b border-surface-border">
                                <td class="px-4 py-3 text-content-primary">{{ $package->name }}</td>
                                <td class="px-4 py-3">{{ number_format($package->price) }}</td>
                                <td class="px-4 py-3">{{ $package->slots }}</td>
                                <td class="px-4 py-3">{{ $package->duration_days }}</td>
                                <td class="px-4 py-3">{{ $package->is_active ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.packages.edit', $package) }}" class="theme-link text-sm">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $packages->links() }}</div>
            </div>
        </x-layouts.main-layout>
    </div>
</x-app-layout>