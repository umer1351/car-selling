@props([
    'items' => [],
    'name' => '',
    'title',
    'value'=>'',
])

<label for="{{ $name }}" class="theme-label font-medium">{{ $title }}</label>
<div class="flex flex-wrap items-center gap-3">
    @foreach ($items as $item)
    <div class="flex items-center">
            @if ($value == $item->id)
                <input id="{{ $name }}-{{ $item->id }}" type="radio" value="{{ $item->id }}"
                     name="{{ $name }}" class="hidden peer" checked/>
            @else
                <input id="{{ $name }}-{{ $item->id }}" type="radio" value="{{ $item->id }}"
                    name="{{ $name }}" class="hidden peer" />
            @endif
            <label for="{{ $name }}-{{ $item->id }}"
                class="border border-surface-border rounded-full px-4 py-2 text-sm font-medium text-content-primary bg-surface-elevated peer-checked:bg-accent peer-checked:text-surface-primary peer-checked:border-accent cursor-pointer transition-colors">
                {{ $item->name }}
            </label>
        </div>
    @endforeach
</div>
@error($name)
<span class="text-red-400 text-sm">{{$message}}</span>
@enderror