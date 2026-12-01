{{--
    One-off notification after a form posts back: session('toast') = [type, title, message],
    type 'success' or 'error'. A failed validation shows the error one on its own, since the
    fields themselves say what to fix. Top right, under the header, clear of the WhatsApp
    button and quote bar in the bottom corner. Success clears itself; an error stays until closed.
--}}
@php
    $toast = session('toast') ?? (isset($errors) && $errors->any() ? [
        'type' => 'error',
        'title' => 'A few details need fixing',
        'message' => 'Check the highlighted fields and send again.',
    ] : null);
@endphp

@if ($toast)
    @php($success = $toast['type'] === 'success')
    <div
        x-data="{ open: false }"
        x-init="requestAnimationFrame(() => open = true); @if ($success) setTimeout(() => open = false, 7000) @endif"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        @keydown.escape.window="open = false"
        class="fixed inset-x-4 top-[84px] z-[60] sm:inset-x-auto sm:right-6 lg:top-[100px] sm:w-[24rem] print:hidden"
        role="{{ $success ? 'status' : 'alert' }}"
        aria-live="{{ $success ? 'polite' : 'assertive' }}"
    >
        <div class="flex gap-4 bg-nexa-navy text-white pl-5 pr-2 py-4 shadow-2xl shadow-black/30 ring-1 ring-white/10 border-l-4 {{ $success ? 'border-nexa-green' : 'border-nexa-red' }}">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center {{ $success ? 'bg-nexa-green' : 'bg-nexa-red' }}" aria-hidden="true">
                @if ($success)
                    <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square"><path d="m4.5 10.5 3.5 3.5 7.5-8"/></svg>
                @else
                    <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square"><path d="M10 4.5v7M10 15v.5"/></svg>
                @endif
            </span>
            <div class="min-w-0 flex-1">
                <p class="font-display font-medium">{{ $toast['title'] }}</p>
                <p class="mt-1 text-sm text-white/70 leading-relaxed">{{ $toast['message'] }}</p>
            </div>
            <button
                type="button"
                @click="open = false"
                class="flex h-8 w-8 shrink-0 items-center justify-center text-white/55 hover:text-white hover:bg-white/10 transition-colors"
                aria-label="Dismiss"
            >
                <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5 5 15"/></svg>
            </button>
        </div>
    </div>
@endif
