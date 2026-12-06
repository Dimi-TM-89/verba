<?php

use App\Concerns\WithNotifications;
use App\Livewire\Forms\WordForm;
use App\Models\Caput;
use App\Models\Word;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * Admin: manage words (Vinyl Shop equivalent: Admin > Records).
 * Course: "Admin: Managing Records" -> #[Url] filters, pagination, updated() hook,
 * a Livewire Form Object (App\Livewire\Forms\WordForm) in a flyout modal, delete with confirmation.
 * Sorting by clicking the column headers comes from "Admin: Managing Genres".
 *
 * Created with: php artisan make:livewire pages::admin.words --mfc
 * Unlike the public word list, the teacher also sees words of hidden (inactive) capita.
 */
new class extends Component
{
    use WithNotifications;
    use WithPagination;

    // The Form Object: Livewire creates the instance, the view binds with wire:model="form.latin"
    public WordForm $form;

    // Filters and pagination, kept in the URL (bookmarkable). except: = default value -> left out of the URL
    #[Url(as: 'q', except: '')]
    public string $filter = '';

    #[Url(except: '%')]
    public string $caput = '%';

    #[Url(as: 'soort', except: '%')]
    public string $partOfSpeech = '%';

    #[Url(except: 10)]
    public int $perPage = 10;

    // Sorting (same resort() pattern as the capita page)
    public string $sortColumn = 'caput_id';

    public string $sortDirection = 'asc';

    public function resort(string $column): void
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    // A filter changed -> back to page 1 (course: "Reset pagination after filter changes")
    public function updated($propertyName, $propertyValue): void
    {
        if (in_array($propertyName, ['filter', 'caput', 'partOfSpeech', 'perPage'])) {
            $this->resetPage();
        }
    }

    // "Nieuw woord": empty form + open the flyout. The caput filter (if set) is used as default caput.
    public function create(): void
    {
        $this->form->reset();
        $this->resetValidation();
        if ($this->caput !== '%') {
            $this->form->caput_id = (int) $this->caput;
        }
        Flux::modal('wordModal')->show();
    }

    // Edit: copy the word into the form (route model binding: id -> Word) and open the same flyout
    public function edit(Word $word): void
    {
        $this->resetValidation();
        $this->form->set($word);
        Flux::modal('wordModal')->show();
    }

    // Save button: the Form Object validates and stores, the component handles modal + toast
    public function saveWord(): void
    {
        // remember this before save(), because the toast text depends on it
        $isUpdate = (bool) $this->form->word;

        $this->form->save();

        Flux::modal('wordModal')->close();
        $this->toastSuccess('<b>'.e($this->form->latin).'</b> is '.($isUpdate ? 'aangepast' : 'toegevoegd'));
        $this->form->reset();
    }

    /*
     * Called by the confirmation modal (data-confirm-param = the id).
     * Quiz results keep their copy of the word: attempt_lines.word_id is set to null (nullOnDelete).
     */
    public function delete(Word $word): void
    {
        $word->delete();
        $this->toastSuccess('<b>'.e($word->latin).'</b> is verwijderd');
    }

    // All capita (also inactive ones) for the filter and the select in the form
    #[Computed]
    public function capita()
    {
        return Caput::query()->orderBy('number')->get();
    }

    #[Computed]
    public function words()
    {
        return Word::query()
            ->searchLatinOrDutch($this->filter)
            // when(): only add the where clause when a caput / part of speech is chosen ('%' = all)
            ->when($this->caput !== '%', fn ($query) => $query->where('caput_id', $this->caput))
            ->when($this->partOfSpeech !== '%', fn ($query) => $query->where('part_of_speech', $this->partOfSpeech))
            ->orderBy($this->sortColumn, $this->sortDirection)
            ->orderBy('id')     // second sort: the order of the book inside a caput
            ->paginate($this->perPage);
    }
};
