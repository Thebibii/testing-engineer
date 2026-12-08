@props(['coa' => null, 'categories' => collect()])

<form method="POST" action="{{ $coa ? route('coas.update', $coa) : route('coas.store') }}" class="space-y-5">
    @csrf
    @if ($coa)
        @method('PUT')
    @endif

    <x-main.accounting.form-errors :fields="['kode', 'nama', 'coa_category_id']" />

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <x-ui.field class="sm:col-span-1" data-invalid="{{ $errors->has('kode') ? 'true' : 'false' }}">
            <x-ui.label for="kode">Kode</x-ui.label>
            <x-ui.input id="kode" name="kode" value="{{ old('kode', $coa?->kode) }}" required maxlength="10"
                inputmode="numeric" aria-invalid="{{ $errors->has('kode') ? 'true' : 'false' }}" />
            @error('kode')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        </x-ui.field>

        <x-ui.field class="sm:col-span-2" data-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}">
            <x-ui.label for="nama">Nama akun</x-ui.label>
            <x-ui.input id="nama" name="nama" value="{{ old('nama', $coa?->nama) }}" required maxlength="100"
                aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" />
            @error('nama')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        </x-ui.field>
    </div>

    <x-ui.field data-invalid="{{ $errors->has('coa_category_id') ? 'true' : 'false' }}">
        <x-ui.label for="coa_category_id">Kategori</x-ui.label>
        <x-main.accounting.select id="coa_category_id" name="coa_category_id" required
            :invalid="$errors->has('coa_category_id')">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('coa_category_id', $coa?->coa_category_id) === (string) $category->id)>
                    {{ $category->nama }} ({{ $category->type_label }})
                </option>
            @endforeach
        </x-main.accounting.select>
        @error('coa_category_id')
            <x-ui.field.error>{{ $message }}</x-ui.field.error>
        @enderror
    </x-ui.field>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <x-ui.button as="a" href="{{ route('coas.index') }}" variant="outline">
            Batal
        </x-ui.button>
    </div>
</form>
