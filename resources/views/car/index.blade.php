<x-app-layout title="My Car">
    <div class="p-4 xl:px-12 py-4">
    <x-layouts.main-layout title="My Cars">
        <div class="p-4 overflow-x-auto">
        <table
            class="h-full w-full text-sm text-left rtl:text-right text-content-secondary theme-card">
            <thead class="text-xs text-content-primary uppercase bg-surface-elevated">
                <tr>
                    <th scope="col" class="px-6 py-3 border-b border-surface-border">
                        Image
                    </th>
                    <th scope="col" class="text-center px-6 py-3 border-b border-surface-border">
                        Title
                    </th>
                    <th scope="col" class="text-center px-6 py-3 border-b border-surface-border">
                        Date
                    </th>
                    <th scope="col" class="text-center px-6 py-3 border-b border-surface-border">
                        Published
                    </th>
                    <th scope="col" class="px-6 py-3 border-b border-surface-border text-right">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cars as $car)
                    <tr class="border-b border-surface-border hover:bg-surface-elevated/50 transition-colors">
                        <td class="px-6 py-4">
                            <a href="{{ route('car.show', $car) }}">
                                @if ($car->primaryImage && file_exists(storage_path('app/public/' . $car->primaryImage->image_path)))
                                    <img
                                        src="{{ asset('storage/' . $car->primaryImage->image_path) }}"
                                        alt="{{ $car->model?->name ?? 'Car' }}"
                                        class="max-w-[100px] rounded"
                                    >
                                @else
                                    <div class="w-[100px] h-[70px] bg-surface-elevated flex items-center justify-center rounded border border-surface-border">
                                        <span class="text-xs text-content-secondary">No Image</span>
                                    </div>
                                @endif
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center font-medium text-content-primary whitespace-nowrap">
                            {{ $car->year }} - {{ $car->maker->name }} {{ $car->model->name }}
                        </td>
                        <td class="px-6 py-4 text-center text-content-secondary">
                            {{ $car->getCreatedDate() }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $car->published_at ? 'Yes' : 'No' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('car.edit', $car) }}" class="text-accent hover:text-accent-hover transition-colors" aria-label="Edit">
                                    <svg data-lucide="pencil" class="w-6 h-6"></svg>
                                </a>
                                <a href="{{ route('car.show', $car) }}" class="text-green-500 hover:text-green-400 transition-colors" aria-label="View">
                                    <svg data-lucide="image" class="w-6 h-6"></svg>
                                </a>
                                <form action="{{ route('car.destroy', $car) }}" method="POST" class="flex justify-center">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" aria-label="Delete">
                                        <svg data-lucide="trash-2" class="w-6 h-6"></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="h-[350px] md:h-[500px] px-6 py-4 text-center text-content-secondary">
                            You don't have any car yet. <a href="{{route('car.create')}}" class="theme-link">Add new car</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        {{ $cars->onEachSide(1)->links('pagination') }}
    </x-layouts.main-layout>
    </div>
</x-app-layout>