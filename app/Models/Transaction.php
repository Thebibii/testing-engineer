<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'chart_of_account_id',
        'tanggal',
        'description',
        'debit',
        'credit',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
    ];

    public function chartOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id');
    }

    /** Nilai bertanda sesuai saldo normal kategori (pendapatan: kredit, beban: debit). */
    public function signedAmount(): float
    {
        $debit = (float) $this->debit;
        $credit = (float) $this->credit;

        return $this->chartOfAccount?->category?->isIncome()
            ? $credit - $debit
            : $debit - $credit;
    }

    public function scopeBetweenPeriod(Builder $query, ?string $start, ?string $end): Builder
    {
        if ($start) {
            $query->whereDate('tanggal', '>=', $start.'-01');
        }

        if ($end) {
            $query->whereDate('tanggal', '<=', date('Y-m-t', strtotime($end.'-01')));
        }

        return $query;
    }

    public function scopeForCoa(Builder $query, $coaId): Builder
    {
        return $coaId ? $query->where('chart_of_account_id', $coaId) : $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('description', 'like', "%{$term}%")
                ->orWhereHas('chartOfAccount', function (Builder $query) use ($term) {
                    $query->where('kode', 'like', "%{$term}%")
                        ->orWhere('nama', 'like', "%{$term}%");
                });
        });
    }
}
