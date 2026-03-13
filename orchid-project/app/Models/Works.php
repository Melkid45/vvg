<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Works extends Model
{
    use AsSource, Attachable, HasFactory, Sortable;

    protected $table = 'works';

    protected $fillable = [
        'name',
        'logo',
        'link',
        'sort',
    ];

    protected $casts = [
        'logo' => 'array',
    ];

    public function getSortColumnName(): string
    {
        return 'sort';
    }

    protected static function booted(): void
    {
        static::creating(function (self $work): void {
            if ($work->getSortColumnValue() !== null) {
                return;
            }

            $nextSort = static::query()->max($work->getSortColumnName()) ?? 0;

            $work->setSortColumn($nextSort + 1);
        });
    }
}
