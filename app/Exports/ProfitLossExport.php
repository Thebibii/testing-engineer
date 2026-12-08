<?php

namespace App\Exports;

use App\Services\ProfitLossReport;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ProfitLossExport implements WithMultipleSheets
{
    public function __construct(private readonly ProfitLossReport $report) {}

    public function sheets(): array
    {
        return [
            'Laporan P&L' => new ProfitLossSheet($this->report),
            'Transaksi' => new TransactionsSheet($this->report),
        ];
    }
}
