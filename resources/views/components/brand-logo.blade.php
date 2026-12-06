@props([
    'size' => 36,
])

<svg
    {{ $attributes->merge(['width' => $size, 'height' => $size, 'viewBox' => '0 0 48 48', 'fill' => 'none', 'xmlns' => 'http://www.w3.org/2000/svg', 'aria-hidden' => 'true']) }}
>
    <defs>
        <linearGradient id="imLogoGold" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#f5d598"/>
            <stop offset="55%" stop-color="#e2b462"/>
            <stop offset="100%" stop-color="#c48a35"/>
        </linearGradient>
        <linearGradient id="imLogoRose" x1="12" y1="10" x2="36" y2="38" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#ffffff" stop-opacity="0.96"/>
            <stop offset="100%" stop-color="#f7dce8" stop-opacity="0.9"/>
        </linearGradient>
    </defs>
    <!-- Outer boutique diamond frame -->
    <rect x="6" y="6" width="36" height="36" rx="11" stroke="url(#imLogoGold)" stroke-width="2.2" fill="rgba(255,255,255,0.06)"/>
    <!-- Inner geometric boutique crest -->
    <path d="M24 12L33 24L24 36L15 24L24 12Z" stroke="url(#imLogoRose)" stroke-width="2" fill="rgba(255,255,255,0.1)"/>
    <!-- Center monogram accent -->
    <circle cx="24" cy="24" r="3.4" fill="url(#imLogoGold)"/>
    <path d="M24 16.5V19M24 29V31.5M17.5 24H19.5M28.5 24H30.5" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
</svg>
