<x-app-layout title="Add New Car">
    <x-form-page title="Add New Car" description="Enter vehicle details and upload photos. Listings use these photos on the marketplace.">
        <form action="{{ route('car.store') }}" method="POST" class="space-y-8" enctype="multipart/form-data">
            @csrf
            @include('car.partials.fields')
            @include('car.partials.image-manager')
            <x-form-actions>
                <x-button title="Reset" type="reset" customClass="btn-outline-accent !w-auto px-6" />
                <x-button title="Create car" type="submit" customClass="!w-auto px-8" />
                <a href="{{ route('car.index') }}" class="btn-outline-accent inline-flex items-center px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>