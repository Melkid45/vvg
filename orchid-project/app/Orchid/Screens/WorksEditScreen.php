<?php

namespace App\Orchid\Screens;

use App\Models\Works;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class WorksEditScreen extends Screen
{
    public $work;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Works $work): iterable
    {
        $this->work = $work;

        return [
            'work' => $work,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return $this->work->exists ? 'Update work' : 'Create work';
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
                ->canSee(! $this->work->exists),
            Button::make('Update')
                ->method('save')
                ->icon('bs.check-circle')
                ->canSee($this->work->exists),
            Button::make('Remove')
                ->method('remove')
                ->icon('bs.trash')
                ->canSee($this->work->exists),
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
                    Input::make('work.name')
                        ->title('Name')
                        ->placeholder('Write work name'),
                    Input::make('work.link')
                        ->title('Link')
                        ->placeholder('https://example.com'),
                ]),
                Upload::make('work.logo')
                    ->maxFiles(1)
                    ->title('Logo'),
            ]),
        ];
    }

    public function save(Request $request, ImageService $images)
    {
        $request->validate([
            'work.name' => 'required|string|max:255',
            'work.link' => 'nullable|string',
        ]);

        $payload = $request->get('work', []);
        $images->optimize($payload['logo'] ?? null);

        $this->work->fill($payload)->save();

        Toast::success('Work saved!');

        return redirect()->route('platform.work.list');
    }

    public function remove()
    {
        $this->work->delete();

        Toast::success('Work removed!');

        return redirect()->route('platform.work.list');
    }
}
