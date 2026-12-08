<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\ProfitLossReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $years = Transaction::query()
            ->selectRaw('YEAR(tanggal) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($year) => (int) $year)
            ->all();

        $selectedYear = (int) $request->query('tahun');

        if (! in_array($selectedYear, $years, true)) {
            $selectedYear = $years[0] ?? (int) now()->year;
        }

        $report = ProfitLossReport::make($selectedYear.'-01', $selectedYear.'-12');
        $totals = $report->totals();

        $transactionCount = Transaction::query()
            ->whereBetween('tanggal', [$report->startDate(), $report->endDate()])
            ->count();

        return view('pages.accounting.dashboard', [
            'title' => 'Dashboard',
            'report' => $report,
            'totals' => $totals,
            'years' => $years,
            'selectedYear' => $selectedYear,
            'transactionCount' => $transactionCount,
            'chart' => [
                'labels' => array_values($report->monthLabels()),
                'income' => array_map(fn ($value) => (float) $value, array_values($totals['income'])),
                'expense' => array_map(fn ($value) => (float) $value, array_values($totals['expense'])),
            ],
        ]);
    }
}
