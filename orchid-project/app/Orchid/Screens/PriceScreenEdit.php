<?php

namespace App\Orchid\Screens;

use App\Models\PriceItems;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class PriceScreenEdit extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */ 
    public $price;
    public function query(PriceItems $price): iterable
    {
        $this->price = $price;
        return [
            'price_items' => $price,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return $this->price->exists ? 'Update price list' : 'Create price list';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Save')
            ->method('save')
            ->icon('bs.check-circle')
            ->canSee(!$this->price->exists),
            Button::make('Update')
            ->method('save')
            ->icon('bs.check-circle')
            ->canSee($this->price->exists),
            Button::make('Remove')
            ->method('remove')
            ->icon('bs.trash')
            ->canSee($this->price->exists),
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
            Layout::rows([
                Group::make([
                    Input::make('price_items.plan')
                    ->title('Plan')
                    ->placeholder('Write plan'),
                    Input::make('price_items.price')
                    ->title('Price')
                    ->placeholder('Write price'),
                    Input::make('price_items.rate')
                    ->title('Rate')
                    ->placeholder('Write rate'),
                ]),
                Input::make('price_items.title')
                ->title('Title')
                ->placeholder('Write Title'),
                Matrix::make('price_items.attrs')
                ->columns([
                    'item' => 'Item'
                ])
                ->fields([
                    'item' => Input::make()
                ])
            ])
        ];
    }
    function save(Request $request) {
        $request->validate([
            'price_items.title' => 'required|string|max:255'
        ]);

        $this->price->fill($request->get('price_items'))->save();

        Toast::success('Price Saved!');
        return redirect()->route('platform.price.list');
    }
    function remove() {
        $this->price->delete();

        Toast::success('Price list removed!');
        return redirect()->route('platform.price.list');
    }
}
