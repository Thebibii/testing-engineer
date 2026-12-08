<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class CoaCategory extends Model
{
    public const TYPE_INCOME = 'income';

    public const TYPE_EXPENSE = 'expense';

    protected $table = 'coa_categories';

    protected $fillable = [
        'nama',
        'type',
    ];

    /** Daftar tipe kategori beserta labelnya. */
    public static function typeLabels(): array
    {
        return [
            self::TYPE_INCOME => 'Pendapatan',
            self::TYPE_EXPENSE => 'Beban',
        ];
    }

    public function chartOfAccounts(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class, 'coa_category_id');
    }

    public function transactions(): HasManyThrough
    {
        return $this->hasManyThrough(
            Transaction::class,
            ChartOfAccount::class,
            'coa_category_id',
            'chart_of_account_id',
            'id',
            'id'
        );
    }

    public function isIncome(): bool
    {
        return $this->type === self::TYPE_INCOME;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::typeLabels()[$this->type] ?? $this->type;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where('nama', 'like', "%{$term}%");
    }
}
