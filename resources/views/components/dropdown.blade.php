@props(['dropdownContent' => '', 'id' => 'dropdown', 'default' => true])

<div class="relative cursor-pointer text-content-primary" id="{{ $id }}-container">
    @if ($default)
        <button type="button" onclick="toggleDropdown('{{ $id }}')" class="flex gap-2 items-center text-content-primary hover:text-accent transition-colors">
            {{ $slot }}
        </button>
    @else
        <span onclick="toggleDropdown('{{ $id }}')" class="cursor-pointer">
            {{ $slot }}
        </span>
    @endif
    <div id="{{ $id }}" class="absolute right-0 mt-2 w-48 bg-surface-card border border-surface-border rounded-md shadow-lg shadow-black/50 hidden z-50">
        {{ $dropdownContent }}
    </div>
</div>
<script>
    function toggleDropdown(id) {
        const dropdown = document.getElementById(id);
        dropdown.classList.toggle('hidden');
        document.addEventListener('click', function(event) {
        if (!event.target.closest(`#${id}-container`)) {
                dropdown.classList.add('hidden');
            }
        });
    }
</script>