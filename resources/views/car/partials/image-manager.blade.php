@props([
    'car' => null,
    'maxImages' => \App\Services\CarImageService::MAX_IMAGES,
])
@php
    $existing = $car?->images ?? collect();
    $existingPayload = $existing->map(fn ($img) => [
        'id' => $img->id,
        'url' => \App\Services\CarImageService::imageUrl($img->image_path),
        'path' => $img->image_path,
        'isPrimary' => (bool) $car?->primaryImage && $car->primaryImage->id === $img->id,
    ])->values();
@endphp
<x-form-section title="Photos">
    <p class="text-sm text-content-secondary">Upload at least one photo, up to {{ $maxImages }}. The primary photo appears on marketplace cards.</p>
    @error('images')
        <span class="text-red-500 text-sm block">{{ $message }}</span>
    @enderror
  @error('images.*')
        <span class="text-red-500 text-sm block">{{ $message }}</span>
    @enderror
    <input type="hidden" name="primary_new_index" id="primary_new_index" value="{{ old('primary_new_index', '0') }}">
    <div id="existing-primary-holder">
        @if ($car && old('primary_image_id'))
            <input type="hidden" name="primary_image_id" value="{{ old('primary_image_id') }}">
        @endif
    </div>
    <div class="theme-upload-zone">
        <label for="images" class="flex flex-col items-center justify-center w-full cursor-pointer p-6">
            <svg data-lucide="image" class="w-10 h-10 text-content-secondary"></svg>
            <p class="text-sm mt-2">Choose images</p>
            <p class="text-xs text-content-secondary">JPEG, PNG, WebP or GIF — max 5MB each</p>
            <input type="file" name="images[]" id="images" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="hidden">
        </label>
    </div>
    <ul id="car-image-gallery" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></ul>
</x-form-section>
<script>
    (function () {
        const maxImages = {{ (int) $maxImages }};
        const existing = @json($existingPayload);
        const fileInput = document.getElementById('images');
        const gallery = document.getElementById('car-image-gallery');
        const primaryNewIndex = document.getElementById('primary_new_index');
        let newFiles = [];
        let removedIds = new Set(@json(old('remove_images', [])));
        let primaryExistingId = @json(old('primary_image_id', $car?->primaryImage?->id));

        function syncPrimaryHidden() {
            gallery.querySelectorAll('input[name="remove_images[]"]').forEach((el) => el.remove());
            removedIds.forEach((id) => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'remove_images[]';
                hidden.value = id;
                gallery.appendChild(hidden);
            });
            let primaryInput = gallery.querySelector('input[name="primary_image_id"]');
            if (primaryExistingId) {
                if (!primaryInput) {
                    primaryInput = document.createElement('input');
                    primaryInput.type = 'hidden';
                    primaryInput.name = 'primary_image_id';
                    gallery.appendChild(primaryInput);
                }
                primaryInput.value = primaryExistingId;
            } else if (primaryInput) {
                primaryInput.remove();
            }
        }

        function totalCount() {
            return existing.filter((e) => !removedIds.has(e.id)).length + newFiles.length;
        }

        function render() {
            gallery.innerHTML = '';
            existing.forEach((item) => {
                if (removedIds.has(item.id)) return;
                const li = document.createElement('li');
                li.className = 'relative group';
                const isPrimary = primaryExistingId === item.id;
                li.innerHTML = `
                    <img src="${item.url ?? ''}" alt="" class="w-full h-32 object-cover rounded-lg border ${isPrimary ? 'border-accent ring-2 ring-accent/50' : 'border-surface-border'}">
                    <motion-div class="absolute inset-x-0 bottom-0 p-2 flex justify-between gap-1 bg-gradient-to-t from-black/80 to-transparent rounded-b-lg">
                        <label class="text-xs text-content-primary flex items-center gap-1 cursor-pointer">
                            <input type="radio" name="primary_pick" value="existing-${item.id}" ${isPrimary ? 'checked' : ''}>
                            Primary
                        </label>
                        <button type="button" data-remove-existing="${item.id}" class="text-xs text-red-300 hover:text-red-200">Remove</button>
                    </motion-div>
                `.replace('motion-div', 'div');
                gallery.appendChild(li);
            });

            newFiles.forEach((file, index) => {
                const url = URL.createObjectURL(file);
                const li = document.createElement('li');
                li.className = 'relative';
                const isPrimary = !primaryExistingId && parseInt(primaryNewIndex.value, 10) === index;
                li.innerHTML = `
                    <img src="${url}" alt="" class="w-full h-32 object-cover rounded-lg border ${isPrimary ? 'border-accent ring-2 ring-accent/50' : 'border-surface-border'}">
                    <div class="absolute inset-x-0 bottom-0 p-2 flex justify-between gap-1 bg-gradient-to-t from-black/80 to-transparent rounded-b-lg">
                        <label class="text-xs text-content-primary flex items-center gap-1 cursor-pointer">
                            <input type="radio" name="primary_pick" value="new-${index}" ${isPrimary ? 'checked' : ''}>
                            Primary
                        </label>
                        <button type="button" data-remove-new="${index}" class="text-xs text-red-300 hover:text-red-200">Remove</button>
                    </div>
                `;
                gallery.appendChild(li);
            });

            syncPrimaryHidden();
        }

        gallery.addEventListener('change', (event) => {
            if (!(event.target instanceof HTMLInputElement) || event.target.name !== 'primary_pick') return;
            const value = event.target.value;
            if (value.startsWith('existing-')) {
                primaryExistingId = parseInt(value.replace('existing-', ''), 10);
                primaryNewIndex.value = '0';
            } else if (value.startsWith('new-')) {
                primaryExistingId = null;
                primaryNewIndex.value = value.replace('new-', '');
            }
            render();
        });

        gallery.addEventListener('click', (event) => {
            const target = event.target;
            if (!(target instanceof HTMLElement)) return;
            const removeExisting = target.getAttribute('data-remove-existing');
            const removeNew = target.getAttribute('data-remove-new');
            if (removeExisting) {
                removedIds.add(parseInt(removeExisting, 10));
                if (primaryExistingId === parseInt(removeExisting, 10)) {
                    primaryExistingId = null;
                }
                render();
            }
            if (removeNew !== null) {
                const idx = parseInt(removeNew, 10);
                newFiles.splice(idx, 1);
                if (!primaryExistingId) {
                    primaryNewIndex.value = '0';
                }
                render();
                refreshFileInput();
            }
        });

        function refreshFileInput() {
            const dataTransfer = new DataTransfer();
            newFiles.forEach((file) => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;
        }

        fileInput.addEventListener('change', () => {
            const incoming = Array.from(fileInput.files ?? []);
            const allowed = maxImages - existing.filter((e) => !removedIds.has(e.id)).length - newFiles.length;
            incoming.slice(0, Math.max(0, allowed)).forEach((file) => newFiles.push(file));
            if (newFiles.length && !primaryExistingId && primaryNewIndex.value === '') {
                primaryNewIndex.value = '0';
            }
            render();
            refreshFileInput();
        });

        render();
    })();
</script>