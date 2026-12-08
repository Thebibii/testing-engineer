@if (session('status'))
    <x-ui.alert variant="success">
        <x-svg.check-circle class="size-5" />
        <x-ui.alert.title>{{ session('status') }}</x-ui.alert.title>
    </x-ui.alert>
@endif

@if (session('error'))
    <x-ui.alert variant="destructive">
        <x-svg.alert class="size-5" />
        <x-ui.alert.title>{{ session('error') }}</x-ui.alert.title>
    </x-ui.alert>
@endif
