@props(['transaction' => null, 'accounts' => collect()])

<form method="POST"
    action="{{ $transaction ? route('transactions.update', $transaction) : route('transactions.store') }}"
    class="space-y-5">
    @csrf
    @if ($transaction)
        @method('PUT')
    @endif

    <x-main.accounting.form-errors :fields="['tanggal', 'chart_of_account_id', 'description', 'debit', 'credit']" />

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <x-ui.field data-invalid="{{ $errors->has('tanggal') ? 'true' : 'false' }}">
            <x-ui.label for="tanggal">Tanggal</x-ui.label>
            <x-ui.input id="tanggal" name="tanggal" type="date" required
                max="{{ now()->format('Y-m-d') }}"
                value="{{ old('tanggal', $transaction?->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                aria-invalid="{{ $errors->has('tanggal') ? 'true' : 'false' }}" />
            @error('tanggal')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        </x-ui.field>

        <x-ui.field data-invalid="{{ $errors->has('chart_of_account_id') ? 'true' : 'false' }}">
            <x-ui.label for="chart_of_account_id">COA</x-ui.label>
            <x-main.accounting.select id="chart_of_account_id" name="chart_of_account_id" required
                :invalid="$errors->has('chart_of_account_id')">
                <option value="">Pilih COA</option>
                @foreach ($accounts->groupBy(fn ($account) => $account->category?->nama ?? '-') as $categoryName => $group)
                    <optgroup label="{{ $categoryName }}">
                        @foreach ($group as $account)
                            <option value="{{ $account->id }}"
                                @selected((string) old('chart_of_account_id', $transaction?->chart_of_account_id) === (string) $account->id)>
                                {{ $account->kode }} - {{ $account->nama }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </x-main.accounting.select>
            @error('chart_of_account_id')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        </x-ui.field>
    </div>

    <x-ui.field data-invalid="{{ $errors->has('description') ? 'true' : 'false' }}">
        <x-ui.label for="description">Keterangan</x-ui.label>
        <x-ui.input id="description" name="description" maxlength="255"
            value="{{ old('description', $transaction?->description) }}" aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}" />
        @error('description')
            <x-ui.field.error>{{ $message }}</x-ui.field.error>
        @enderror
    </x-ui.field>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <x-ui.field data-invalid="{{ $errors->has('debit') ? 'true' : 'false' }}">
            <x-ui.label for="debit">Debit</x-ui.label>
            <x-ui.input id="debit" name="debit" type="number" step="0.01" min="0" class="text-end"
                value="{{ old('debit', $transaction ? (float) $transaction->debit : '') }}"
                aria-invalid="{{ $errors->has('debit') ? 'true' : 'false' }}" />
            @error('debit')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        </x-ui.field>

        <x-ui.field data-invalid="{{ $errors->has('credit') ? 'true' : 'false' }}">
            <x-ui.label for="credit">Kredit</x-ui.label>
            <x-ui.input id="credit" name="credit" type="number" step="0.01" min="0" class="text-end"
                value="{{ old('credit', $transaction ? (float) $transaction->credit : '') }}"
                aria-invalid="{{ $errors->has('credit') ? 'true' : 'false' }}" />
            @error('credit')
                <x-ui.field.error>{{ $message }}</x-ui.field.error>
            @enderror
        </x-ui.field>
    </div>

    <p class="text-xs text-gray-500 dark:text-gray-400">Isi salah satu kolom saja, debit atau kredit.</p>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <x-ui.button as="a" href="{{ route('transactions.index') }}" variant="outline">
            Batal
        </x-ui.button>
    </div>
</form>
