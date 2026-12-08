@extends('layouts.app')

@section('content')
    @php
        $headClass = 'px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400';
        $amountClass = 'px-5 py-4 text-end text-sm text-gray-700 sm:px-6 dark:text-gray-300';
    @endphp

    <x-main.accounting.page-header title="Transaksi">
        <x-slot:actions>
            <x-ui.button as="a" href="{{ route('transactions.create') }}" size="sm">
                Tambah Transaksi
            </x-ui.button>
        </x-slot:actions>
    </x-main.accounting.page-header>

    <div class="space-y-6" x-data="{ deleteAction: '', deleteLabel: '', submitting: false }">
        <x-main.accounting.flash />

        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-4 p-5 sm:p-6">
                <form method="GET" action="{{ route('transactions.index') }}"
                    class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                    <x-ui.input name="q" value="{{ $filters['q'] }}"
                        placeholder="Cari keterangan, kode, atau nama akun" class="h-10 sm:w-64" />
                    <x-main.accounting.select name="coa" class="sm:w-56">
                        <option value="">Semua COA</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected($filters['coa'] === (string) $account->id)>
                                {{ $account->kode }} - {{ $account->nama }}
                            </option>
                        @endforeach
                    </x-main.accounting.select>
                    <x-ui.input name="start" type="month" value="{{ $filters['start'] }}" class="h-10 sm:w-40"
                        aria-label="Dari bulan" />
                    <x-ui.input name="end" type="month" value="{{ $filters['end'] }}" class="h-10 sm:w-40"
                        aria-label="Sampai bulan" />
                    <div class="flex items-center gap-2">
                        <x-ui.button type="submit" variant="outline" size="sm">Filter</x-ui.button>
                        <x-ui.button as="a" href="{{ route('transactions.index') }}" variant="ghost" size="sm">
                            Reset
                        </x-ui.button>
                    </div>
                </form>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-800">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Transaksi</p>
                        <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white/90">
                            {{ number_format((int) $summary->total_rows, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-800">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Total debit</p>
                        <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white/90">
                            {{ \App\Support\Format::money($summary->total_debit, true) }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-200 px-4 py-3 dark:border-gray-800">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Total kredit</p>
                        <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white/90">
                            {{ \App\Support\Format::money($summary->total_credit, true) }}
                        </p>
                    </div>
                </div>
            </div>

            <x-ui.dialog>
                <div class="max-w-full overflow-x-auto border-t border-gray-100 dark:border-gray-800">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="{{ $headClass }}">Tanggal</th>
                                <th class="{{ $headClass }}">COA</th>
                                <th class="{{ $headClass }}">Keterangan</th>
                                <th class="{{ $headClass }} text-end">Debit</th>
                                <th class="{{ $headClass }} text-end">Kredit</th>
                                <th class="{{ $headClass }} text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($transactions as $transaction)
                                <tr class="transition hover:bg-gray-50/60 dark:hover:bg-white/2">
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                        {{ $transaction->tanggal?->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <span class="block text-sm font-medium text-gray-800 dark:text-white/90">
                                            {{ $transaction->chartOfAccount?->kode }} - {{ $transaction->chartOfAccount?->nama }}
                                        </span>
                                        <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">
                                            {{ $transaction->chartOfAccount?->category?->nama }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                        {{ $transaction->description ?: '-' }}
                                    </td>
                                    <td class="{{ $amountClass }}">
                                        @if ((float) $transaction->debit > 0)
                                            <x-main.accounting.money :value="$transaction->debit" />
                                        @else
                                            <span class="text-gray-300 dark:text-gray-600">-</span>
                                        @endif
                                    </td>
                                    <td class="{{ $amountClass }}">
                                        @if ((float) $transaction->credit > 0)
                                            <x-main.accounting.money :value="$transaction->credit" />
                                        @else
                                            <span class="text-gray-300 dark:text-gray-600">-</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-ui.button as="a" href="{{ route('transactions.edit', $transaction) }}"
                                                variant="outline" size="xs">
                                                Ubah
                                            </x-ui.button>
                                            <x-ui.button type="button" variant="destructive" size="xs"
                                                data-action="{{ route('transactions.destroy', $transaction) }}"
                                                data-label="{{ ($transaction->description ?: 'Transaksi #'.$transaction->id).' ('.$transaction->tanggal?->format('d/m/Y').')' }}"
                                                @click="deleteAction = $el.dataset.action; deleteLabel = $el.dataset.label; submitting = false; show()">
                                                Hapus
                                            </x-ui.button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <x-main.accounting.table-empty :colspan="6" />
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-ui.dialog.content :show-close-button="false">
                    <x-ui.dialog.header>
                        <x-ui.dialog.title>Hapus transaksi?</x-ui.dialog.title>
                        <x-ui.dialog.description>
                            <span x-text="deleteLabel"></span> akan dihapus. Tindakan ini tidak bisa dibatalkan.
                        </x-ui.dialog.description>
                    </x-ui.dialog.header>

                    <x-ui.dialog.footer>
                        <x-ui.dialog.close as-child>
                            <x-ui.button variant="outline" size="sm">Batal</x-ui.button>
                        </x-ui.dialog.close>

                        <form method="POST" x-bind:action="deleteAction"
                            @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="destructive" size="sm">
                                <span x-text="submitting ? 'Menghapus...' : 'Hapus'"></span>
                            </x-ui.button>
                        </form>
                    </x-ui.dialog.footer>
                </x-ui.dialog.content>
            </x-ui.dialog>

            <div class="px-5 pb-5 sm:px-6">
                {{ $transactions->links('components.main.accounting.pagination') }}
            </div>
        </div>
    </div>
@endsection
