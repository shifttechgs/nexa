@props(['text' => null])

{{--
    Oversized footer wordmark — the ShiftTech signature close.
    Pieces rise in on scroll, a slow light sweep crosses them, and a soft spotlight
    follows the cursor. All motion is off under prefers-reduced-motion.

    With `text`, the pieces are letters. Without it, they are the Nexa logo itself:
    the N mark and the e, x and a, traced to SVG (public/images/wordmark) and used as
    masks over the same light layers, so the logo reads as the same lit surface.
--}}
<div
    {{ $attributes->merge(['class' => 'footer-wordmark-wrap px-4 pb-4 sm:pb-6 overflow-hidden']) }}
    aria-hidden="true"
    x-data="{ shown: false, spot: false }"
    x-intersect.once.margin.-10%="shown = true"
    @mouseenter="spot = true"
    @mouseleave="spot = false"
    @mousemove="$el.style.setProperty('--mx', $event.clientX + 'px'); $el.style.setProperty('--my', $event.clientY + 'px')"
    :class="{ 'is-revealed': shown, 'is-spot': spot }"
>
    @if ($text)
        <p class="footer-wordmark text-center text-[23vw] lg:text-[17rem]">@foreach (mb_str_split($text) as $i => $letter)<span class="fw-letter" style="--i: {{ $i }}">{{ $letter }}</span>@endforeach</p>
    @else
        {{-- Pieces share one viewBox, so they stack in place; 652x277 is the traced logo's size. --}}
        <div class="footer-logomark mx-auto w-[88vw] lg:w-[54rem] aspect-[652/277]">
            @foreach (['n', 'e', 'x', 'a'] as $i => $piece)
                <span class="fw-letter fw-piece" style="--i: {{ $i }}; --piece: url('{{ asset('images/wordmark/'.$piece.'.svg') }}')"></span>
            @endforeach
        </div>
    @endif
</div>
