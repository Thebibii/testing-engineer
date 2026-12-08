<?php

namespace App\Exports;

use App\Services\ProfitLossReport;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class TransactionsSheet implements FromArray, WithColumnWidths, WithEvents, WithTitle
{
    public function __construct(private readonly ProfitLossReport $report) {}

    public function title(): string
    {
        return 'Transaksi';
    }

    public function array(): array
    {
        $rows = [
            ['Tanggal', 'Kode COA', 'Nama COA', 'Kategori', 'Keterangan', 'Debit', 'Kredit'],
        ];

        foreach ($this->report->transactions() as $transaction) {
            $rows[] = [
                $transaction->tanggal?->format('d/m/Y'),
                $transaction->chartOfAccount?->kode,
                $transaction->chartOfAccount?->nama,
                $transaction->chartOfAccount?->category?->nama,
                $transaction->description,
                (float) $transaction->debit,
                (float) $transaction->credit,
            ];
        }

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14,
            'B' => 12,
            'C' => 26,
            'D' => 22,
            'E' => 40,
            'F' => 16,
            'G' => 16,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                $sheet->getStyle('A1:G1')->getFont()->setBold(true);
                $sheet->getStyle('A1:G1')->getAlignment()->setHorizontal('center');

                if ($lastRow > 1) {
                    $sheet->getStyle("F2:G{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0;[Red]-#,##0');
                }

                $sheet->freezePane('A2');
            },
        ];
    }
}
