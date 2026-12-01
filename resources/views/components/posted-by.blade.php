@props(['dealer' => false])

<span {{ $attributes->merge(['class' => 'theme-badge']) }}>
    {{ $dealer ? 'Posted by dealer' : 'Posted by end user' }}
</span>
