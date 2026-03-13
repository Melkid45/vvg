<?php

namespace App\Orchid\Screens;

use App\Models\Works;
use App\Orchid\Layouts\WorksListLayout;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;

class WorksListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'works' => Works::query()->sorted()->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Works List';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make('New Work')
                ->route('platform.work.edit')
                ->icon('bs.plus'),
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
            WorksListLayout::class,
        ];
    }
}
