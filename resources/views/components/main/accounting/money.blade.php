@props(['value' => 0, 'prefix' => false])

@php
    $amount = (float) $value;
@endphp

<span {{ $attributes->merge(['class' => $amount < 0 ? 'text-red-500 dark:text-red-400' : '']) }}>
    {{ \App\Support\Format::money($amount, $prefix) }}
</span>
