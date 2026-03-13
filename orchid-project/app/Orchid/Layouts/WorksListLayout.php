<?php

namespace App\Orchid\Layouts;

use App\Models\Works;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Sight;

class WorksListLayout extends Sortable
{
    protected $target = 'works';

    protected function columns(): iterable
    {
        return [
            Sight::make('name', 'Name')
                ->render(function (Works $work) {
                    return Link::make($work->name ?: 'Untitled')
                        ->route('platform.work.edit', $work);
                }),
        ];
    }
}
