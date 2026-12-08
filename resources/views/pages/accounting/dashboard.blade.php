@extends('layouts.app')

@section('content')
    @php
        $hasChartData = array_sum($chart['income']) > 0 || array_sum($chart['expense']) > 0;
        $yearHint = 'Tahun '.$selectedYear;
    @endphp

    <x-main.accounting.page-header title="Dashboard" description="Ringkasan pendapatan, beban, dan laba bersih tahun {{ $selectedYear }}.">
        @if (count($years) > 1)
            <x-slot:actions>
                <form method="GET" action="{{ route('dashboard') }}" class="w-32">
                    <x-main.accounting.select name="tahun" aria-label="Pilih tahun"
                        onchange="this.form.submit()">
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected($year === $selectedYear)>{{ $year }}</option>
                        @endforeach
                    </x-main.accounting.select>
                </form>
            </x-slot:actions>
        @endif
    </x-main.accounting.page-header>

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-main.accounting.stat-card label="Total Pendapatan"
                :value="\App\Support\Format::money($totals['income_total'], true)" :hint="$yearHint" tone="success">
                <x-svg.arrow-up class="size-5" />
            </x-main.accounting.stat-card>

            <x-main.accounting.stat-card label="Total Beban"
                :value="\App\Support\Format::money($totals['expense_total'], true)" :hint="$yearHint" tone="error">
                <x-svg.arrow-down class="size-5" />
            </x-main.accounting.stat-card>

            <x-main.accounting.stat-card label="Laba Bersih"
                :value="\App\Support\Format::money($totals['net_total'], true)" :hint="$yearHint" tone="brand">
                <x-svg.bar-chart class="size-5" />
            </x-main.accounting.stat-card>

            <x-main.accounting.stat-card label="Jumlah Transaksi"
                :value="number_format($transactionCount, 0, ',', '.')" :hint="$yearHint" tone="gray">
                <x-svg.task class="size-5" />
            </x-main.accounting.stat-card>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-5 py-5 sm:px-6">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    Pemasukan &amp; Pengeluaran per Bulan
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Perbandingan pemasukan dan pengeluaran per bulan pada tahun {{ $selectedYear }}.
                </p>
            </div>

            <div class="border-t border-gray-100 px-5 py-5 sm:px-6 dark:border-gray-800">
                @if ($hasChartData)
                    <div class="max-w-full overflow-x-auto custom-scrollbar">
                        <div data-dashboard-chart="accounting-trend" data-config='@json($chart)'
                            class="min-w-[560px]"></div>
                    </div>
                @else
                    <p class="py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                        Belum ada data.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
