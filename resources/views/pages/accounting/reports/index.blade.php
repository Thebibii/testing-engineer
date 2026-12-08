@extends('layouts.app')

@section('content')
    @php
        $headClass = 'px-5 py-3 text-xs font-medium text-gray-500 sm:px-6 dark:text-gray-400';
        $periods = $report->periods();
        $labels = $report->monthLabels();
        $rows = $report->rows();
        $totals = $report->totals();
    @endphp

    <x-main.accounting.page-header title="Laporan Laba Rugi">
        <x-slot:actions>
            <x-ui.button as="a" href="{{ route('report.export', ['start' => $start, 'end' => $end]) }}" size="sm">
                Export Excel
            </x-ui.button>
        </x-slot:actions>
    </x-main.accounting.page-header>

    <div class="space-y-6">
        <x-main.accounting.flash />

        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col gap-4 p-5 sm:p-6">
                <form method="GET" action="{{ route('report.index') }}"
                    class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                    <x-ui.field class="sm:w-44">
                        <x-ui.label for="start">Dari bulan</x-ui.label>
                        <x-ui.input id="start" name="start" type="month" value="{{ $start }}" class="h-10" />
                    </x-ui.field>

                    <x-ui.field class="sm:w-44">
                        <x-ui.label for="end">Sampai bulan</x-ui.label>
                        <x-ui.input id="end" name="end" type="month" value="{{ $end }}" class="h-10" />
                    </x-ui.field>

                    <div class="flex items-center gap-2">
                        <x-ui.button type="submit" variant="outline" size="sm">Terapkan</x-ui.button>
                        <x-ui.button as="a" href="{{ route('report.index') }}" variant="ghost" size="sm">
                            Reset
                        </x-ui.button>
                    </div>
                </form>

                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge size="sm" :color="$start === $fullStart && $end === $fullEnd ? 'primary' : 'gray'">
                        <a href="{{ route('report.index', ['start' => $fullStart, 'end' => $fullEnd]) }}">Semua data</a>
                    </x-ui.badge>
                    @foreach ($years as $year)
                        <x-ui.badge size="sm"
                            :color="$start === $year.'-01' && $end === $year.'-12' ? 'primary' : 'gray'">
                            <a href="{{ route('report.index', ['start' => $year.'-01', 'end' => $year.'-12']) }}">{{ $year }}</a>
                        </x-ui.badge>
                    @endforeach
                </div>

                <p class="text-xs text-gray-500 dark:text-gray-400">
                    Pendapatan dihitung dari kredit dikurangi debit, beban dari debit dikurangi kredit.
                    <span class="ms-1 font-medium text-gray-700 dark:text-gray-300">{{ $report->periodLabel() }}</span>
                </p>
            </div>

            <div class="max-w-full overflow-x-auto border-t border-gray-100 dark:border-gray-800">
                <table class="min-w-full">
                    <thead class="border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="{{ $headClass }} text-start">Kategori</th>
                            @foreach ($periods as $period)
                                <th class="{{ $headClass }} text-end">{{ $labels[$period] }}</th>
                            @endforeach
                            <th class="{{ $headClass }} text-end">Total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($rows[\App\Models\CoaCategory::TYPE_INCOME] as $row)
                            <tr class="transition hover:bg-gray-50/60 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                    {{ $row['category']->nama }}
                                </td>
                                @foreach ($periods as $period)
                                    <td class="px-5 py-4 text-end text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                        <x-main.accounting.money :value="$row['amounts'][$period]" />
                                    </td>
                                @endforeach
                                <td class="px-5 py-4 text-end text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                    <x-main.accounting.money :value="$row['total']" />
                                </td>
                            </tr>
                        @endforeach

                        <tr class="bg-gray-50 dark:bg-white/5">
                            <td class="px-5 py-4 text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                Total Pendapatan
                            </td>
                            @foreach ($periods as $period)
                                <td class="px-5 py-4 text-end text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                    <x-main.accounting.money :value="$totals['income'][$period]" />
                                </td>
                            @endforeach
                            <td class="px-5 py-4 text-end text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                <x-main.accounting.money :value="$totals['income_total']" />
                            </td>
                        </tr>

                        @foreach ($rows[\App\Models\CoaCategory::TYPE_EXPENSE] as $row)
                            <tr class="transition hover:bg-gray-50/60 dark:hover:bg-white/2">
                                <td class="px-5 py-4 text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                    {{ $row['category']->nama }}
                                </td>
                                @foreach ($periods as $period)
                                    <td class="px-5 py-4 text-end text-sm text-gray-700 sm:px-6 dark:text-gray-300">
                                        <x-main.accounting.money :value="$row['amounts'][$period]" />
                                    </td>
                                @endforeach
                                <td class="px-5 py-4 text-end text-sm font-medium text-gray-800 sm:px-6 dark:text-white/90">
                                    <x-main.accounting.money :value="$row['total']" />
                                </td>
                            </tr>
                        @endforeach

                        <tr class="bg-gray-50 dark:bg-white/5">
                            <td class="px-5 py-4 text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                Total Beban
                            </td>
                            @foreach ($periods as $period)
                                <td class="px-5 py-4 text-end text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                    <x-main.accounting.money :value="$totals['expense'][$period]" />
                                </td>
                            @endforeach
                            <td class="px-5 py-4 text-end text-sm font-semibold text-gray-800 sm:px-6 dark:text-white/90">
                                <x-main.accounting.money :value="$totals['expense_total']" />
                            </td>
                        </tr>

                        <tr class="bg-brand-50 dark:bg-brand-500/10">
                            <td class="px-5 py-4 text-sm font-semibold text-brand-700 sm:px-6 dark:text-brand-300">
                                Laba Bersih
                            </td>
                            @foreach ($periods as $period)
                                <td class="px-5 py-4 text-end text-sm font-semibold text-brand-700 sm:px-6 dark:text-brand-300">
                                    <x-main.accounting.money :value="$totals['net'][$period]" />
                                </td>
                            @endforeach
                            <td class="px-5 py-4 text-end text-sm font-semibold text-brand-700 sm:px-6 dark:text-brand-300">
                                <x-main.accounting.money :value="$totals['net_total']" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($report->isEmpty())
                <p class="border-t border-gray-100 px-5 py-4 text-sm text-gray-500 sm:px-6 dark:border-gray-800 dark:text-gray-400">
                    Tidak ada transaksi pada periode ini.
                </p>
            @endif
        </div>
    </div>
@endsection
