<x-app-layout title="Edit dealer profile">
    <x-form-page title="Edit dealer profile">
        @if (session('success'))
            <p class="text-accent text-sm">{{ session('success') }}</p>
        @endif
        <form method="POST" action="{{ route('dealer.profile.update', $profile) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('dealer.profile._form', ['profile' => $profile])
            <x-form-actions>
                <x-button type="submit" title="Save changes" customClass="!w-auto px-8" />
                <a href="{{ route('dealer.profile.show') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>