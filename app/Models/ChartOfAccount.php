<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    protected $table = 'chart_of_accounts';

    protected $fillable = [
        'coa_category_id',
        'kode',
        'nama',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CoaCategory::class, 'coa_category_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'chart_of_account_id');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('kode', 'like', "%{$term}%")
                ->orWhere('nama', 'like', "%{$term}%");
        });
    }
}
