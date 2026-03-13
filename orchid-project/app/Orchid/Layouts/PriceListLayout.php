<?php

namespace App\Orchid\Layouts;

use App\Models\PriceItems;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Layouts\Sortable;
use Orchid\Screen\Sight;
class PriceListLayout extends Sortable
{
    /**
     * Data source.
     *
     * The name of the key to fetch it from the query.
     * The results of which will be elements of the table.
     *
     * @var string
     */
    protected $target = 'price_items';

    /**
     * Get the table cells to be displayed.
     *
     * @return Sight[]
     */
    protected function columns(): iterable
    {
        return [
            Sight::make('title', 'Title')
            ->render(function (PriceItems $price) {
                return Link::make($price->title)
                    ->route('platform.price.edit', $price);
            }),
        ];
    }
}
