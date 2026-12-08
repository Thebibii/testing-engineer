<?php

namespace App\Support;

class Format
{
    private const MONTHS = [
        1 => ['Januari', 'Jan'],
        2 => ['Februari', 'Feb'],
        3 => ['Maret', 'Mar'],
        4 => ['April', 'Apr'],
        5 => ['Mei', 'Mei'],
        6 => ['Juni', 'Jun'],
        7 => ['Juli', 'Jul'],
        8 => ['Agustus', 'Agu'],
        9 => ['September', 'Sep'],
        10 => ['Oktober', 'Okt'],
        11 => ['November', 'Nov'],
        12 => ['Desember', 'Des'],
    ];

    /** Format angka rupiah tanpa desimal, pemisah ribuan titik. */
    public static function money(float|int|string|null $value, bool $withPrefix = false): string
    {
        $value = (float) $value;
        $formatted = number_format($value, 0, ',', '.');

        return $withPrefix ? 'Rp '.$formatted : $formatted;
    }

    /** '2022-01' menjadi 'Jan 2022' atau 'Januari 2022'. */
    public static function monthLabel(string $period, bool $short = true): string
    {
        [$year, $month] = array_pad(explode('-', $period), 2, null);
        $month = (int) $month;

        if (! isset(self::MONTHS[$month])) {
            return $period;
        }

        return self::MONTHS[$month][$short ? 1 : 0].' '.$year;
    }

    public static function periodLabel(string $start, string $end, bool $short = false): string
    {
        if ($start === $end) {
            return self::monthLabel($start, $short);
        }

        return self::monthLabel($start, $short).' - '.self::monthLabel($end, $short);
    }

    /** Daftar bulan berurutan antar dua periode ('Y-m'). */
    public static function periodsBetween(string $start, string $end): array
    {
        $periods = [];
        $cursor = strtotime($start.'-01');
        $limit = strtotime($end.'-01');

        while ($cursor <= $limit) {
            $periods[] = date('Y-m', $cursor);
            $cursor = strtotime('+1 month', $cursor);
        }

        return $periods;
    }
}
