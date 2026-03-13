<?php

namespace App\Orchid\Screens;

use App\Models\Contact;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ContactScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $contact = Contact::firstOrCreate([]);
        return [
            'contact' => $contact
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Contact';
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
                Group::make([
                    Upload::make('contact.logo_light')
                        ->maxFiles(1)
                        ->title('Upload Logo light'),
                    Upload::make('contact.logo_dark')
                        ->maxFiles(1)
                        ->title('Upload Logo dark'),
                ]),
                TextArea::make('contact.address')
                    ->title('Address')
                    ->placeholder('Write contact'),
                Input::make('contact.email')
                    ->title('Email')
                    ->placeholder('Write email'),
                Input::make('contact.rights')
                    ->title('Rights')
                    ->placeholder('Write rights'),
                TextArea::make('contact.about')
                    ->title('About')
                    ->placeholder('Write about'),
            ])

        ];
    }
    public function save(Request $request, ImageService $images)
    {
        $payload = $request->get('contact', []);
        $images->optimize($payload['logo_light'] ?? null);
        $images->optimize($payload['logo_dark'] ?? null);

        $contact = Contact::firstOrNew([]);
        $contact->fill($payload)->save();

        Toast::success('Contact saved!');
        return redirect()->route('platform.contact');
    }
}
