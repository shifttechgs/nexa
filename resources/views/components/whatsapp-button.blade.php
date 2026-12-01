@props(['message' => "Hello Nexa, I'd like to enquire about your products."])

{{-- Floating WhatsApp link. Shares the bottom-right corner with <x-quote-bar />,
     so it lifts clear whenever the quote bar is on screen ($store.quote.barVisible). --}}
@php
    $number = preg_replace('/\D/', '', config('services.whatsapp.number') ?? '');
@endphp

@if ($number)
    <a
        href="https://wa.me/{{ $number }}?text={{ rawurlencode($message) }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat with Nexa on WhatsApp"
        x-data
        :class="$store.quote.barVisible && '-translate-y-[4.5rem] sm:-translate-y-20'"
        class="group fixed bottom-4 right-4 z-40 flex h-14 w-14 items-center justify-center bg-[#25D366] text-white shadow-lg shadow-black/25 transition duration-300 ease-out hover:bg-[#1FB457] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#25D366]/40 sm:bottom-6 sm:right-6 motion-reduce:transition-none print:hidden"
    >
        <span class="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap bg-nexa-navy px-3 py-1.5 text-sm font-medium text-white opacity-0 shadow-md transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100 sm:block">
            Chat on WhatsApp
        </span>

        <svg viewBox="0 0 32 32" class="h-7 w-7 fill-current" aria-hidden="true">
            <path d="M16.004 3C9.377 3 4 8.377 4 15.004c0 2.386.66 4.62 1.807 6.53L4 29l7.64-1.766a11.94 11.94 0 0 0 4.364.82h.005c6.627 0 12.004-5.377 12.004-12.005C28.013 8.377 22.636 3 16.004 3Zm7.03 17.017c-.297.836-1.47 1.531-2.406 1.735-.64.137-1.475.246-4.29-.92-3.6-1.492-5.914-5.147-6.096-5.386-.176-.24-1.458-1.94-1.458-3.7 0-1.76.905-2.622 1.226-2.983.32-.36.7-.45.933-.45.234 0 .467.002.671.013.216.011.505-.082.79.603.297.716.994 2.475 1.081 2.655.088.18.146.39.03.63-.117.24-.176.39-.35.6-.176.21-.37.47-.53.63-.176.176-.36.367-.155.717.204.35.905 1.494 1.943 2.42 1.335 1.19 2.462 1.559 2.813 1.734.35.176.556.147.76-.088.205-.234 1.376-1.606 1.744-2.156.37-.55.74-.457 1.24-.274.5.184 3.19 1.505 3.74 1.778.55.274.916.41 1.05.64.135.234.135 1.352-.163 2.188Z"/>
        </svg>
    </a>
@endif
