<?php

use App\Concerns\WithNotifications;
use App\Models\Caput;
use App\Models\Word;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * Public word list (Vinyl Shop equivalent: the shop page).
 * Course: "Shop: master section" (cards + pagination), "Shop: detail section" (modal),
 * "Shop: filter section" (search, selects, #[Url], updated()).
 *
 * Multi-file Livewire component (MFC): this file holds the logic as an anonymous class,
 * words.blade.php next to it is the view. Livewire finds the view by itself (no render()).
 * Public page: the route is NOT inside the auth group (minimum requirement: public page with pagination + filter).
 */
new class extends Component
{
    // Pagination: WithPagination adds the page number to the URL and gives us resetPage()
    use WithPagination;
    // Toasts and confirmation modals (course: "Notification Components")
    use WithNotifications;

    public int $perPage = 12;

    // The word shown in the detail modal (null until a pupil clicks "Details")
    public ?Word $selectedWord = null;

    /*
     * Filters. #[Url] keeps them in the query string (?q=amicus&caput=1), so a filtered list can be
     * bookmarked or shared and the back button works. except: = the default value, then the parameter
     * is left out of the URL. '%' means "all" (same trick as the Vinyl Shop genre filter).
     */
    #[Url(as: 'q', except: '')]
    public string $filter = '';
    #[Url(except: '%')]
    public string $caput = '%';
    #[Url(as: 'soort', except: '%')]
    public string $partOfSpeech = '%';

    /*
     * Practice set: the real feature comes in Part 2 of the course (Cart helper -> PracticeSet helper).
     * Route model binding: Livewire turns the id from wire:click="addToPracticeSet(12)" into a Word model.
     */
    public function addToPracticeSet(Word $word): void
    {
        // Placeholder until Part 2: a toast instead of a real action.
        // The toast shows HTML (x-html), so we escape the word with e() to be safe.
        $this->toastInfo('<b>'.e($word->latin).'</b> kan straks in je oefenset. Die functie komt binnenkort!', [
            'heading' => 'Oefenset',
        ]);
    }

    // Detail section: remember the clicked word and open the Flux modal by its name
    public function showWord(Word $word): void
    {
        $this->selectedWord = $word;

        Flux::modal('wordModal')->show();
    }

    /*
     * Lifecycle hook: runs after every property change from wire:model.
     * A filter can make the number of pages smaller, so go back to page 1.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['perPage', 'filter', 'caput', 'partOfSpeech'])) {
            $this->resetPage();
        }
    }

    /*
     * Options for the caput select: only active capita that have words,
     * withCount('words') adds a words_count attribute (no N+1 queries).
     * #[Computed]: called as $this->capita in the view, cached during one request.
     */
    #[Computed]
    public function capita(): Collection
    {
        return Caput::query()
            ->active()
            ->has('words')
            ->withCount('words')
            ->orderBy('number')
            ->get();
    }

    // The paginated word list with all active filters
    #[Computed]
    public function words()
    {
        return Word::query()
            ->inActiveCaput()                                   // scope: hide words of inactive capita
            ->searchLatinOrDutch($this->filter)                 // scope: search Latin (with/without length marks) or Dutch
            ->when($this->caput !== '%')                        // apply the next where ONLY when a caput is selected
                ->where('caput_id', $this->caput)
            ->when($this->partOfSpeech !== '%')
                ->where('part_of_speech', $this->partOfSpeech)
            ->orderBy('caput_id')->orderBy('id')                // the order of the book
            ->paginate($this->perPage);
    }
};
