<?php

namespace App\Orchid\Screens;

use App\Models\PriceItems;
use App\Orchid\Layouts\PriceListLayout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

class PriceListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(PriceItems $price): iterable
    {
        return [
            'price_items' => PriceItems::query()->sorted()->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Pricing List';
    }
    public function permission(): ?iterable
    {
        return [
            'platform.price.list',
        ];
    }
    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make('New Price List')
                ->route('platform.price.edit')
                ->icon('bs.plus')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            PriceListLayout::class
        ];
    }
}
