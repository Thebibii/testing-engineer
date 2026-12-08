@props(['category' => null, 'typeLocked' => false])

<form method="POST" action="{{ $category ? route('categories.update', $category) : route('categories.store') }}"
    class="space-y-5">
    @csrf
    @if ($category)
        @method('PUT')
    @endif

    <x-main.accounting.form-errors :fields="['nama', 'type']" />

    <x-ui.field data-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}">
        <x-ui.label for="nama">Nama kategori</x-ui.label>
        <x-ui.input id="nama" name="nama" value="{{ old('nama', $category?->nama) }}" required maxlength="100"
            aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" />
        @error('nama')
            <x-ui.field.error>{{ $message }}</x-ui.field.error>
        @enderror
    </x-ui.field>

    <x-ui.field data-invalid="{{ $errors->has('type') ? 'true' : 'false' }}">
        <x-ui.label for="type">Tipe</x-ui.label>

        @if ($typeLocked)
            <x-main.accounting.select id="type" disabled>
                <option>{{ $category->type_label }}</option>
            </x-main.accounting.select>
            <input type="hidden" name="type" value="{{ $category->type }}">
            <p class="text-xs text-gray-500 dark:text-gray-400">Tipe kategori tidak bisa diubah karena sudah memiliki
                transaksi.</p>
        @else
            <x-main.accounting.select id="type" name="type" :invalid="$errors->has('type')">
                @foreach (\App\Models\CoaCategory::typeLabels() as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $category?->type ?? 'income') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </x-main.accounting.select>
            @error('type')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        @endif
    </x-ui.field>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <x-ui.button as="a" href="{{ route('categories.index') }}" variant="outline">
            Batal
        </x-ui.button>
    </div>
</form>
