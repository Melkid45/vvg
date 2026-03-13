<?php

namespace App\Orchid\Screens;

use App\Models\About;
use App\Models\Hero;
use App\Models\HomeSeo;
use App\Models\Price;
use App\Models\Services;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Matrix;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class HomeScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $hero = Hero::firstOrCreate([]);
        $about = About::firstOrCreate([]);
        $services = Services::firstOrCreate([]);
        $price = Price::firstOrCreate([]);
        $seo = HomeSeo::firstOrCreate([]);
        return [
            'hero' => $hero,
            'about' => $about,
            'services' => $services,
            'price' => $price,
            'seo' => $seo,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Home';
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
                Input::make('hero.title')
                    ->title('Title')
                    ->placeholder('Write title'),
                TextArea::make('hero.description')
                    ->title('Description')
                    ->placeholder('Write placeholder'),
                Group::make([
                    Input::make('hero.button')
                        ->title('Button text')
                        ->placeholder('Write button text'),
                    Input::make('hero.button_link')
                        ->title('Button link')
                        ->placeholder('Write button link'),
                ])->fullWidth(),
                Input::make('hero.scroll')
                    ->title('Scroll text')
                    ->placeholder('Write scroll text'),
            ])->title('Hero'),
            Layout::rows([
                Input::make('about.title')
                    ->title('Title')
                    ->placeholder('Write title'),
                TextArea::make('about.description')
                    ->title('Description')
                    ->placeholder('Write placeholder'),
                Matrix::make('about.items')
                    ->columns([
                        'Number' => 'number',
                        'Title' => 'title',
                        'Description' => 'description'
                    ])->fields([
                        'number' => Input::make(),
                        'title' => Input::make(),
                        'description' => TextArea::make(),
                    ])
            ])->title('About'),
            Layout::rows([
                Input::make('services.title')
                    ->title('Title')
                    ->placeholder('Write title'),
                TextArea::make('services.description')
                    ->title('Description')
                    ->placeholder('Write placeholder'),
                Matrix::make('services.items')
                    ->columns([
                        'Icon' => 'icon',
                        'Title' => 'title',
                        'Description' => 'description'
                    ])->fields([
                        'icon' => Input::make(),
                        'title' => Input::make(),
                        'description' => TextArea::make(),
                    ])
            ])->title('Services'),
            Layout::rows([
                Input::make('price.title')
                    ->title('Title')
                    ->placeholder('Write title'),
                Input::make('price.soft_title')
                    ->title('Soft title')
                    ->placeholder('Write soft title'),
            ])->title('Pricing'),
            Layout::rows([
                Input::make('seo.meta_title')
                    ->title('Meta title')
                    ->placeholder('Write meta title'),
                TextArea::make('seo.meta_description')
                    ->title('Meta description')
                    ->rows(4)
                    ->placeholder('Write meta description'),
                TextArea::make('seo.meta_keywords')
                    ->title('Meta keywords')
                    ->rows(3)
                    ->placeholder('keyword one, keyword two'),
                TextArea::make('seo.og_description')
                    ->title('OG description')
                    ->rows(4)
                    ->placeholder('Write OG description'),
                Upload::make('seo.og_image')
                    ->title('OG image')
                    ->maxFiles(1),
            ])->title('SEO')
        ];
    }
    function save(Request $request, ImageService $images)
    {
        $request->validate([
            'hero.title' => 'required|max:255|string',
            'about.title' => 'required|max:255|string',
            'services.title' => 'required|max:255|string',
            'seo.meta_title' => 'nullable|max:255|string',
            'seo.meta_description' => 'nullable|string',
            'seo.meta_keywords' => 'nullable|string',
            'seo.og_description' => 'nullable|string',
        ]);
        $hero = Hero::firstOrNew([]);
        $hero->fill($request->get('hero'))->save();
        // About
        $about = About::firstOrNew([]);
        $about->fill($request->get('about'))->save();

        //Services
        $services = Services::firstOrNew([]);
        $services->fill($request->get('services'))->save();

        //Services
        $price = Price::firstOrNew([]);
        $price->fill($request->get('price'))->save();

        $seoPayload = $request->get('seo', []);
        $images->optimize($seoPayload['og_image'] ?? null);

        $seo = HomeSeo::firstOrNew([]);
        $seo->fill($seoPayload)->save();

        Toast::success('Home page saved!');
        return redirect()->route('platform.home');
    }
}
