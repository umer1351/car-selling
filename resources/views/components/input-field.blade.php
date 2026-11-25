@props(['name'=>'', 'type'=>'text', 'placeholder'=>'', 'class'=>'', 'label'=>'', 'labelClass'=>'', 'value'=>''])
{{--
    This is a reusable input field component with label support.
    Use it like this:
    <x-input-field name="email" label="Email Address" placeholder="Enter your Email Address" />
 --}}
<div class="w-full ">
    @if ($label)<label class="theme-label {{ $labelClass }}">{{ $label }}</label>@endif
    <input name="{{ $name }}" type="{{ $type }}" id="{{ $name }}"
        class="theme-input {{ $class }}"
        placeholder="{{ $placeholder }}" value="{{$value}}" />
    @error($name)
        <span class="text-red-500 text-sm">{{$message}}</span>
    @enderror
</div>
