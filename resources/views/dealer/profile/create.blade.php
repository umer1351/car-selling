<x-app-layout title="Dealer application">
    <x-form-page
        title="Become a verified dealer"
        description="Submit your business details for administrator review. Verification is required before dealer-only marketplace features unlock."
    >
        @if (session('success'))
            <p class="text-accent text-sm">{{ session('success') }}</p>
        @endif
        <form method="POST" action="{{ route('dealer.profile.store') }}" class="space-y-6">
            @csrf
            @include('dealer.profile._form')
            <x-form-actions>
                <x-button type="submit" title="Submit application" customClass="!w-auto px-8" />
                <a href="{{ route('customer.dashboard') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>