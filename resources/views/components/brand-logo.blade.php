@props(['light' => false])

<img
    src="/img/cybertech-01.png"
    alt="CyberTech"
    {{ $attributes->class([$light ? 'brightness-0 invert' : '']) }}
>
