@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'brand',
])

@php
    $tones = [
        'brand' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400',
        'success' => 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
        'error' => 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500',
        'gray' => 'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-300',
    ];
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-6">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
            <h4 class="mt-2 truncate text-title-sm font-semibold text-gray-800 dark:text-white/90">{{ $value }}</h4>
            @if ($hint)
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
            @endif
        </div>
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['brand'] }}">
            {{ $slot }}
        </span>
    </div>
</div>
