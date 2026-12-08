@props(['fields' => []])

@php
    $others = collect($errors->keys())
        ->reject(fn ($key) => in_array($key, $fields, true))
        ->mapWithKeys(fn ($key) => [$key => $errors->first($key)]);
@endphp

@if ($others->isNotEmpty())
    <x-ui.alert variant="destructive">
        <x-svg.alert class="size-5" />
        <x-ui.alert.title>Periksa kembali isian berikut.</x-ui.alert.title>
        <x-ui.alert.description>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($others as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </x-ui.alert.description>
    </x-ui.alert>
@endif
