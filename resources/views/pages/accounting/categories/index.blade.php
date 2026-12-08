@extends('layouts.app')

@section('content')
    @php
        $headClass = 'px-5 py-3 text-start text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400';
    @endphp

    <x-main.accounting.page-header title="Kategori COA">
        <x-slot:actions>
            <x-ui.button as="a" href="{{ route('categories.create') }}" size="sm">
                Tambah Kategori
            </x-ui.button>
        </x-slot:actions>
    </x-main.accounting.page-header>

    <div class="space-y-6" x-data="{ deleteAction: '', deleteLabel: '', submitting: false }">
        <x-main.accounting.flash />

        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                <form method="GET" action="{{ route('categories.index') }}"
                    class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center">
                    <x-ui.input name="q" value="{{ $search }}" placeholder="Cari nama kategori"
                        class="h-10 sm:w-64" />
                    <div class="flex items-center gap-2">
                        <x-ui.button type="submit" variant="outline" size="sm">Cari</x-ui.button>
                        @if ($search !== '')
                            <x-ui.button as="a" href="{{ route('categories.index') }}" variant="ghost" size="sm">
                                Reset
                            </x-ui.button>
                        @endif
                    </div>
                </form>
            </div>

            <x-ui.dialog>
                <div class="max-w-full overflow-x-auto border-t border-gray-100 dark:border-gray-800">
                    <table class="min-w-full">
                        <thead class="border-b border-gray-100 dark:border-gray-800">
                            <tr>
                                <th class="{{ $headClass }}">Nama kategori</th>
                                <th class="{{ $headClass }}">Tipe</th>
                                <th class="{{ $headClass }} text-end">Jumlah COA</th>
                                <th class="{{ $headClass }} text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse ($categories as $category)
                                <tr class="transition hover:bg-gray-50/60 dark:hover:bg-white/2">
                                    <td class="px-5 py-4 text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                        {{ $category->nama }}
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <x-ui.badge size="sm" :color="$category->isIncome() ? 'success' : 'warning'">
                                            {{ $category->type_label }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-5 py-4 text-end text-sm text-gray-500 sm:px-6 dark:text-gray-400">
                                        {{ $category->chart_of_accounts_count }}
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <x-ui.button as="a" href="{{ route('categories.edit', $category) }}"
                                                variant="outline" size="xs">
                                                Ubah
                                            </x-ui.button>
                                            <x-ui.button type="button" variant="destructive" size="xs"
                                                data-action="{{ route('categories.destroy', $category) }}"
                                                data-label="{{ $category->nama }}"
                                                @click="deleteAction = $el.dataset.action; deleteLabel = $el.dataset.label; submitting = false; show()">
                                                Hapus
                                            </x-ui.button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <x-main.accounting.table-empty :colspan="4" />
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-ui.dialog.content :show-close-button="false">
                    <x-ui.dialog.header>
                        <x-ui.dialog.title>Hapus kategori?</x-ui.dialog.title>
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
                {{ $categories->links('components.main.accounting.pagination') }}
            </div>
        </div>
    </div>
@endsection
