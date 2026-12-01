<x-app-layout :title="$title">
    <x-form-page :title="$title">
        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="theme-label">Name</label>
                    <input type="text" name="name" id="name" class="theme-input" value="{{ old('name', $package->name) }}" required>
                    @error('name')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="price" class="theme-label">Price (AED)</label>
                    <input type="number" name="price" id="price" class="theme-input" min="1" value="{{ old('price', $package->price) }}" required>
                    @error('price')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="duration_days" class="theme-label">Duration (days)</label>
                    <input type="number" name="duration_days" id="duration_days" class="theme-input" min="1" max="365" value="{{ old('duration_days', $package->duration_days) }}" required>
                    @error('duration_days')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="slots" class="theme-label">Cars included</label>
                    <input type="number" name="slots" id="slots" class="theme-input" min="1" max="100" value="{{ old('slots', $package->slots ?? 1) }}" required>
                    @error('slots')<span class="text-red-400 text-sm">{{ $message }}</span>@enderror
                </div>
                <div class="flex items-center gap-2 md:pt-8">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" class="rounded border-surface-border"
                        @checked(old('is_active', $package->is_active ?? true))>
                    <label for="is_active" class="text-content-secondary text-sm">Active package</label>
                </div>
            </div>
            <div>
                <label for="description" class="theme-label">Description</label>
                <textarea name="description" id="description" class="theme-textarea" rows="4">{{ old('description', $package->description) }}</textarea>
            </div>
            <x-form-actions>
                <x-button type="submit" title="Save" customClass="!w-auto px-8" />
                <a href="{{ route('admin.packages.index') }}" class="btn-outline-accent inline-flex px-6 py-3 rounded-md text-sm">Cancel</a>
            </x-form-actions>
        </form>
    </x-form-page>
</x-app-layout>