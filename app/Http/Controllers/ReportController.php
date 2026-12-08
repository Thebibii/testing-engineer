<?php

namespace App\Http\Controllers;

use App\Exports\ProfitLossExport;
use App\Models\Transaction;
use App\Services\ProfitLossReport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $report = ProfitLossReport::make($request->query('start'), $request->query('end'));

        $years = Transaction::query()
            ->selectRaw('DISTINCT YEAR(tanggal) as tahun')
            ->orderBy('tahun')
            ->pluck('tahun');

        return view('pages.accounting.reports.index', [
            'title' => 'Laporan Laba Rugi',
            'report' => $report,
            'start' => $report->start,
            'end' => $report->end,
            'years' => $years,
            'fullStart' => $years->isNotEmpty() ? $years->first().'-01' : $report->start,
            'fullEnd' => $years->isNotEmpty() ? $years->last().'-12' : $report->end,
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $report = ProfitLossReport::make($request->query('start'), $request->query('end'));

        return Excel::download(
            new ProfitLossExport($report),
            'laporan-profit-loss-'.now()->format('Ymd-Hi').'.xlsx'
        );
    }
}
