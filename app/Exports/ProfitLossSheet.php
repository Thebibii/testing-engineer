<?php

namespace App\Exports;

use App\Models\CoaCategory;
use App\Services\ProfitLossReport;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ProfitLossSheet implements FromArray, WithColumnWidths, WithEvents, WithTitle
{
    private array $boldRows = [];

    private int $headerRow = 5;

    public function __construct(private readonly ProfitLossReport $report) {}

    public function title(): string
    {
        return 'Laporan P&L';
    }

    public function array(): array
    {
        $periods = $this->report->periods();
        $rows = $this->report->rows();
        $totals = $this->report->totals();

        $sheet = [
            ['Laporan Laba Rugi'],
            ['Periode', $this->report->periodLabel()],
            ['Dicetak', now()->format('d/m/Y H:i')],
            [''],
            array_merge(['Kategori'], array_values($this->report->monthLabels()), ['Total']),
        ];

        $this->headerRow = count($sheet);

        $this->appendSection($sheet, $rows[CoaCategory::TYPE_INCOME], $periods, $totals['income'], $totals['income_total'], 'Total Pendapatan');

        $sheet[] = [''];

        $this->appendSection($sheet, $rows[CoaCategory::TYPE_EXPENSE], $periods, $totals['expense'], $totals['expense_total'], 'Total Beban');

        $sheet[] = [''];

        $net = ['Laba Bersih'];

        foreach ($periods as $period) {
            $net[] = (float) $totals['net'][$period];
        }

        $net[] = (float) $totals['net_total'];
        $sheet[] = $net;
        $this->boldRows[] = count($sheet);

        return $sheet;
    }

    private function appendSection(array &$sheet, array $rows, array $periods, array $perPeriod, float $grandTotal, string $totalLabel): void
    {
        foreach ($rows as $row) {
            $line = [$row['category']->nama];

            foreach ($periods as $period) {
                $line[] = (float) $row['amounts'][$period];
            }

            $line[] = (float) $row['total'];
            $sheet[] = $line;
        }

        $line = [$totalLabel];

        foreach ($periods as $period) {
            $line[] = (float) $perPeriod[$period];
        }

        $line[] = $grandTotal;
        $sheet[] = $line;

        $this->boldRows[] = count($sheet);
    }

    public function columnWidths(): array
    {
        $widths = ['A' => 28];

        $last = count($this->report->periods()) + 2;

        for ($index = 2; $index <= $last; $index++) {
            $widths[Coordinate::stringFromColumnIndex($index)] = 16;
        }

        return $widths;
    }

    private function lastColumn(): string
    {
        return Coordinate::stringFromColumnIndex(count($this->report->periods()) + 2);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastColumn = $sheet->getHighestColumn();

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle("A{$this->headerRow}:{$lastColumn}{$this->headerRow}")->getFont()->setBold(true);
                $sheet->getStyle("B{$this->headerRow}:{$lastColumn}{$this->headerRow}")->getAlignment()->setHorizontal('center');

                $sheet->getStyle('B'.($this->headerRow + 1).":{$lastColumn}{$lastRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0;[Red]-#,##0');

                foreach (array_unique($this->boldRows) as $row) {
                    $sheet->getStyle("A{$row}:{$lastColumn}{$row}")->getFont()->setBold(true);
                }

                $sheet->freezePane('B'.($this->headerRow + 1));
            },
        ];
    }
}
