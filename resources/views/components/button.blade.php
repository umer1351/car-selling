@props(['type' => 'button', 'class' => 'rounded-md', 'title' => '', 'customClass' => '', 'leftIcon' => '', 'rightIcon' => ''])

{{--
    This is a reusable button component.
    Use it like this:
    <x-button type="submit" class="additional-classes" title="Click Me" />
--}}

<button type="{{ $type }}" @if($customClass) class="{{ $customClass }}" @else class="btn-primary {{ $class }}" @endif >
    {{ $leftIcon }}
    {{ $title }}
    {{ $rightIcon }}
</button>

