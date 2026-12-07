@props([
    'size' => 36,
])

@php
    $uid = 'im_' . uniqid();
@endphp

<svg
    {{ $attributes->merge([
        'width' => $size,
        'height' => $size,
        'viewBox' => '0 0 48 48',
        'fill' => 'none',
        'xmlns' => 'http://www.w3.org/2000/svg',
        'aria-hidden' => 'true',
    ]) }}
>
    <defs>
        <linearGradient id="{{ $uid }}_bg" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#5e2441"/>
            <stop offset="55%" stop-color="#8f4667"/>
            <stop offset="100%" stop-color="#bd6688"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}_gold" x1="8" y1="6" x2="40" y2="42" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#fae1ad"/>
            <stop offset="55%" stop-color="#e5b865"/>
            <stop offset="100%" stop-color="#c98d32"/>
        </linearGradient>
    </defs>

    {{-- Rounded boutique emblem base --}}
    <rect x="3" y="3" width="42" height="42" rx="12" fill="url(#{{ $uid }}_bg)" stroke="url(#{{ $uid }}_gold)" stroke-width="2"/>

    {{-- Boutique shopping bag handle --}}
    <path d="M18.5 17.5V15C18.5 11.96 20.96 9.5 24 9.5C27.04 9.5 29.5 11.96 29.5 15V17.5" stroke="url(#{{ $uid }}_gold)" stroke-width="2.4" stroke-linecap="round"/>

    {{-- Boutique shopping bag body --}}
    <path d="M13 17.5H35L36.8 35C36.96 36.55 35.75 37.9 34.19 37.9H13.81C12.25 37.9 11.04 36.55 11.2 35L13 17.5Z" fill="rgba(255,255,255,0.14)" stroke="#ffffff" stroke-width="2" stroke-linejoin="round"/>

    {{-- Integrated business management bars inside bag --}}
    <rect x="17.5" y="27.5" width="3" height="6" rx="1.2" fill="#ffffff"/>
    <rect x="22.5" y="24" width="3" height="9.5" rx="1.2" fill="url(#{{ $uid }}_gold)"/>
    <rect x="27.5" y="21" width="3" height="12.5" rx="1.2" fill="#ffffff"/>

    {{-- Subtle AI digital spark at upper-right --}}
    <path d="M36.5 9.5L37.4 11.9L39.8 12.8L37.4 13.7L36.5 16.1L35.6 13.7L33.2 12.8L35.6 11.9L36.5 9.5Z" fill="#fae1ad"/>
</svg>
