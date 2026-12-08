@props([
    'invalid' => false,
])

@php
    $classes = 'h-11 w-full appearance-none rounded-[10px] border border-gray-300 bg-white ps-4 pe-9 text-sm font-normal text-gray-800 shadow-theme-xs outline-hidden transition-colors focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500/40';

    if ($invalid) {
        $classes .= ' border-red-500 ring-3 ring-red-500/20';
    }
@endphp

<div class="relative">
    <select {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </select>
    <span class="pointer-events-none absolute inset-y-0 end-3 flex items-center text-gray-500 dark:text-gray-400">
        <svg class="size-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    </span>
</div>
