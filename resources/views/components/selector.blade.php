@props([
    'items'=>[],
    'name'=>'',
    'placeholder'=>'-- Select --',
    'label'=>'',
    'labelClass'=>'',
    'class'=>'',
    'value'=>''])
<div class="w-full">
    @if ($label)<label class="theme-label font-medium {{$labelClass}}">{{ $label }}</label>@endif
    <div class="relative w-full ">
        <select class="theme-input appearance-none {{$class}}" name="{{ $name }}" id="{{ $name }}">
            <option value=""  selected hidden>{{ $placeholder }} </option>
            @forelse ($items as $item )
                @if ($value == $item->id)
                    <option value="{{$item->id}}" selected>{{$item->name}}</option>
                @else
                    <option value="{{$item->id}}">{{$item->name}}</option>
                @endif
            @empty
                <option value="" disabled > No data </option>
            @endforelse
        </select>
        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
            <svg data-lucide="chevron-down" class="w-4 h-4 "></svg>
        </div>
    </div>
    @error($name)
        <span class="text-red-500 text-sm">{{$message}}</span>
    @enderror
</div>

