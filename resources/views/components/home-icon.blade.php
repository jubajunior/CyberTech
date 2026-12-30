@props(['name'])

@php
    $classes = 'size-6';
@endphp

@switch($name)
    @case('laptop')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2.5 19h19l-1.5-3H4l-1.5 3Z"/><path d="M9 19h6"/>
        </svg>
        @break
    @case('phone')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M10.5 18.5h3"/>
        </svg>
        @break
    @case('gaming')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M7.5 8h9a5.5 5.5 0 0 1 5.2 7.2l-.8 2.3a2.2 2.2 0 0 1-3.6.9l-2-1.9H8.7l-2 1.9a2.2 2.2 0 0 1-3.6-.9l-.8-2.3A5.5 5.5 0 0 1 7.5 8Z"/><path d="M8 11v4M6 13h4"/><circle cx="16" cy="12" r=".7" fill="currentColor" stroke="none"/><circle cx="18" cy="14" r=".7" fill="currentColor" stroke="none"/>
        </svg>
        @break
    @case('audio')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M4 14v-2a8 8 0 0 1 16 0v2"/><path d="M4 14h3v6H5a1 1 0 0 1-1-1v-5ZM20 14h-3v6h2a1 1 0 0 0 1-1v-5Z"/>
        </svg>
        @break
    @case('keyboard')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M6 9h.01M10 9h.01M14 9h.01M18 9h.01M6 13h.01M10 13h.01M14 13h.01M18 13h.01M8 16h8"/>
        </svg>
        @break
    @case('mouse')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="6.5" y="2.5" width="11" height="19" rx="5.5"/><path d="M12 3v6"/><path d="M12 7h0"/>
        </svg>
        @break
    @case('accessory')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="5" y="6" width="14" height="12" rx="3"/><path d="M9 6V4h6v2"/><path d="M5 10h14"/><circle cx="12" cy="14" r="1.5"/>
        </svg>
        @break
    @case('home')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="m3 11 9-8 9 8"/><path d="M5 9v11h14V9"/><path d="M9 20v-6h6v6"/>
        </svg>
        @break
    @case('truck')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M3 5h11v12H3zM14 9h4l3 3v5h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>
        </svg>
        @break
    @case('shield')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M12 3 4.5 6v5c0 5 3.2 8.7 7.5 10 4.3-1.3 7.5-5 7.5-10V6L12 3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/>
        </svg>
        @break
    @case('headset')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M4 14v-2a8 8 0 0 1 16 0v2"/><path d="M4 14h3v6H5a1 1 0 0 1-1-1v-5ZM20 14h-3v6h2a1 1 0 0 0 1-1v-5Z"/>
        </svg>
        @break
    @case('digital-service')
        <svg {{ $attributes->merge(['class' => $classes]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18M6 6h.01M9 6h.01"/><path d="m12 11 .9 2.1L15 14l-2.1.9L12 17l-.9-2.1L9 14l2.1-.9L12 11Z"/>
        </svg>
        @break
@endswitch
