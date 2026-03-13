<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class PriceItems extends Model
{
    use AsSource, HasFactory, Sortable;

    protected $table = 'price_items';

    protected $fillable = [
        'title',
        'plan',
        'price',
        'rate',
        'sort',
        'attrs',
    ];

    protected $casts = [
        'attrs' => 'array',
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    protected static function booted(): void
    {
        static::creating(function (self $priceItem): void {
            if ($priceItem->getSortColumnValue() !== null) {
                return;
            }

            $nextSort = static::query()->max($priceItem->getSortColumnName()) ?? 0;

            $priceItem->setSortColumn($nextSort + 1);
        });
    }
}
