<x-app-layout title="Edit Car">
    <x-form-page title="Edit Car" description="Update details, manage photos, or change the primary marketplace image.">
        <form action="{{ route('car.update', $car) }}" method="POST" class="space-y-8" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('car.partials.fields', ['car' => $car])
            @include('car.partials.image-manager', ['car' => $car])
            <x-form-actions>
                <x-button title="Reset" type="reset" customClass="btn-outline-accent !w-auto px-6" />
                <x-button title="Save changes" type="submit" customClass="!w-auto px-8" />
                <a href="{{ route('car.index') }}" class="btn-outline-accent inline-flex items-center px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>