@props(['mark' => false, 'transparent' => false])

@if ($mark)
    <img src="{{ asset('images/favicon-512.png') }}" width="512" height="512" alt="Nexa" {{ $attributes->merge(['class' => 'object-contain']) }} />
@elseif ($transparent)
    {{-- Shown at about 118-137px wide: the 240px copy covers 2x screens, the 360px original 3x. --}}
    <img src="{{ asset('images/nexa-logo-240.webp') }}" srcset="{{ asset('images/nexa-logo-240.webp') }} 240w, {{ asset('images/nexa-logo.webp') }} 360w" sizes="(min-width: 1024px) 137px, 118px" width="360" height="147" alt="Nexa Mining and Engineering Services" fetchpriority="high" {{ $attributes->merge(['class' => 'object-contain']) }} />
@else
    <img src="{{ asset('images/nexa-logo.jpg') }}" width="616" height="252" alt="Nexa Mining and Engineering Services" {{ $attributes->merge(['class' => 'object-contain']) }} />
@endif
