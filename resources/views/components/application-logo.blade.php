{{--
    Nexa logo. Colour version (green N, navy "exa") on light backgrounds; reversed version
    (navy turned white) on navy. tone="light" | "dark" | "header": the header sits over a dark
    hero until the page scrolls, then turns white, so it swaps between the two on Alpine's
    `scrolled` (set on the layout). Shown about 125px wide: 250w covers 2x screens, 380w 3x.
--}}
@props(['mark' => false, 'tone' => 'light', 'priority' => false])

@php
    $alt = 'Nexa Mining and Engineering Services';
    $img = fn (string $version, string $extra = '') => sprintf(
        '<img src="%1$s" srcset="%1$s 250w, %2$s 380w" sizes="(min-width: 1024px) 125px, 94px" width="380" height="195" alt="%3$s"%4$s %5$s>',
        asset("images/nexa-logo-{$version}-250.webp"),
        asset("images/nexa-logo-{$version}-380.webp"),
        $alt,
        $priority ? ' fetchpriority="high"' : '',
        $extra,
    );
    $class = trim('object-contain '.$attributes->get('class'));
@endphp

@if ($mark)
    <img src="{{ asset('images/favicon-512.png') }}" width="512" height="512" alt="Nexa" {{ $attributes->merge(['class' => 'object-contain']) }} />
@elseif ($tone === 'header')
    {!! $img('white', 'class="'.e($class).'" x-show="!scrolled"') !!}
    {!! $img('colour', 'class="'.e($class).'" x-show="scrolled" style="display: none"') !!}
@else
    {!! $img($tone === 'dark' ? 'white' : 'colour', 'class="'.e($class).'"') !!}
@endif
