<?php

namespace App\Services;

use App\Models\CoaCategory;
use App\Models\Transaction;
use App\Support\Format;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Membangun laporan laba rugi per kategori COA dan per bulan.
 *
 * Nilai kategori mengikuti saldo normal: pendapatan = kredit - debit,
 * beban = debit - kredit.
 */
class ProfitLossReport
{
    private ?array $rows = null;

    private ?array $totals = null;

    public function __construct(
        public readonly string $start,
        public readonly string $end,
    ) {}

    public static function make(?string $start = null, ?string $end = null): self
    {
        $latestYear = (int) substr((string) (Transaction::query()->max('tanggal') ?? now()->toDateString()), 0, 4);

        $start = self::normalizeMonth($start);
        $end = self::normalizeMonth($end);

        $start ??= ($end !== null ? (int) substr($end, 0, 4) : $latestYear).'-01';
        $end ??= ((int) substr($start, 0, 4)).'-12';

        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        return new self($start, $end);
    }

    private static function normalizeMonth(?string $value): ?string
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value)) {
            return null;
        }

        return $value;
    }

    public function startDate(): string
    {
        return $this->start.'-01';
    }

    public function endDate(): string
    {
        return date('Y-m-t', strtotime($this->end.'-01'));
    }

    public function periods(): array
    {
        return Format::periodsBetween($this->start, $this->end);
    }

    public function monthLabels(bool $short = true): array
    {
        $labels = [];

        foreach ($this->periods() as $period) {
            $labels[$period] = Format::monthLabel($period, $short);
        }

        return $labels;
    }

    public function periodLabel(): string
    {
        return Format::periodLabel($this->start, $this->end);
    }

    /** Baris laporan: ['income' => [...], 'expense' => [...]]. */
    public function rows(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }

        $sums = DB::table('transactions as t')
            ->join('chart_of_accounts as a', 'a.id', '=', 't.chart_of_account_id')
            ->join('coa_categories as c', 'c.id', '=', 'a.coa_category_id')
            ->whereDate('t.tanggal', '>=', $this->startDate())
            ->whereDate('t.tanggal', '<=', $this->endDate())
            ->selectRaw("c.id as category_id, DATE_FORMAT(t.tanggal, '%Y-%m') as period, SUM(CASE WHEN c.type = 'income' THEN t.credit - t.debit ELSE t.debit - t.credit END) as amount")
            ->groupBy('c.id', 'period')
            ->get();

        $amounts = [];

        foreach ($sums as $sum) {
            $amounts[$sum->category_id][$sum->period] = (float) $sum->amount;
        }

        $categories = CoaCategory::query()
            ->withMin('chartOfAccounts as min_kode', 'kode')
            ->withCount('chartOfAccounts')
            ->get()
            ->sortBy(fn (CoaCategory $category) => $category->min_kode ?? '999999');

        $rows = [
            CoaCategory::TYPE_INCOME => [],
            CoaCategory::TYPE_EXPENSE => [],
        ];

        foreach ($categories as $category) {
            $rowAmounts = [];

            foreach ($this->periods() as $period) {
                $rowAmounts[$period] = $amounts[$category->id][$period] ?? 0.0;
            }

            $rows[$category->type][] = [
                'category' => $category,
                'amounts' => $rowAmounts,
                'total' => array_sum($rowAmounts),
            ];
        }

        return $this->rows = $rows;
    }

    /** Total per kelompok, per bulan, plus total keseluruhan. */
    public function totals(): array
    {
        if ($this->totals !== null) {
            return $this->totals;
        }

        $periods = $this->periods();
        $rows = $this->rows();

        $result = [
            'income' => array_fill_keys($periods, 0.0),
            'expense' => array_fill_keys($periods, 0.0),
            'net' => array_fill_keys($periods, 0.0),
            'income_total' => 0.0,
            'expense_total' => 0.0,
            'net_total' => 0.0,
        ];

        foreach ([CoaCategory::TYPE_INCOME, CoaCategory::TYPE_EXPENSE] as $type) {
            foreach ($rows[$type] as $row) {
                foreach ($periods as $period) {
                    $result[$type][$period] += $row['amounts'][$period];
                }

                $result[$type.'_total'] += $row['total'];
            }
        }

        foreach ($periods as $period) {
            $result['net'][$period] = $result['income'][$period] - $result['expense'][$period];
        }

        $result['net_total'] = $result['income_total'] - $result['expense_total'];

        return $this->totals = $result;
    }

    public function isEmpty(): bool
    {
        return $this->totals()['income_total'] === 0.0
            && $this->totals()['expense_total'] === 0.0;
    }

    /** Query transaksi pada periode laporan. */
    public function transactionsQuery(): Builder
    {
        return Transaction::query()
            ->with(['chartOfAccount.category'])
            ->whereDate('tanggal', '>=', $this->startDate())
            ->whereDate('tanggal', '<=', $this->endDate())
            ->orderBy('tanggal')
            ->orderBy('id');
    }

    public function transactions(): Collection
    {
        return $this->transactionsQuery()->get();
    }
}
