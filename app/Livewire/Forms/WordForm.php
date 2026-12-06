<?php

namespace App\Livewire\Forms;

use App\Models\Word;
use Livewire\Attributes\Validate;
use Livewire\Form;

/**
 * Form Object for the admin words page (Vinyl Shop equivalent: RecordForm).
 * Course: "Admin: Managing Records" > Introduction to Livewire Form Objects.
 * Created with: php artisan livewire:form WordForm
 *
 * NOT a Livewire component (no view, no render()): just a helper class that groups
 * the form fields, their validation rules and the save logic. The page component
 * uses it with `public WordForm $form;` and the view binds with wire:model="form.latin".
 */
class WordForm extends Form
{
    // The word being edited (null = we are creating a new word)
    public ?Word $word = null;

    public ?int $id = null;

    #[Validate('required|exists:capita,id', as: 'caput')]
    public ?int $caput_id = null;

    // The unique rule depends on $id and $caput_id, so it lives in rules() below (only the Dutch label here)
    #[Validate(as: 'Latijns woord')]
    public string $latin = '';

    #[Validate('nullable|max:50', as: 'middenkolom')]
    public string $middle_column = '';

    // in: only the keys of Word::GENDERS are allowed (an empty select = no gender)
    #[Validate('nullable|in:m,f,n', as: 'geslacht')]
    public string $gender = '';

    #[Validate('required|in:noun,verb,adjective,pronoun,numeral,invariable,family', as: 'woordsoort')]
    public string $part_of_speech = 'noun';

    #[Validate('required|max:255', as: 'Nederlandse betekenis')]
    public string $dutch = '';

    /*
     * Dynamic rule (course: "Fix the unique validation rule").
     * unique:words,latin,{id},id,caput_id,{caput_id}
     *   -> the Latin word must be unique WITHIN its caput,
     *   -> ignoring the row with this id (otherwise an update would clash with itself).
     * When creating, $this->id is null, so no row is ignored.
     */
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'latin' => "required|max:50|unique:words,latin,{$this->id},id,caput_id,{$this->caput_id}",
        ];
    }

    // Edit mode: copy the values of an existing word into the form fields
    public function set(Word $word): void
    {
        $this->word = $word;
        $this->id = $word->id;
        $this->caput_id = $word->caput_id;
        $this->latin = $word->latin;
        $this->middle_column = $word->middle_column ?? '';
        $this->gender = $word->gender ?? '';
        $this->part_of_speech = $word->part_of_speech;
        $this->dutch = $word->dutch;
    }

    // Create or update, depending on whether a word was set()
    public function save(): void
    {
        // trim() first, so ' amicus ' and 'amicus' count as the same word for the unique rule
        $this->latin = trim($this->latin);
        $this->dutch = trim($this->dutch);

        $validated = $this->validate();

        // An empty middle column is stored as null (no value) instead of ''.
        // (An empty gender becomes null in the gender mutator of the Word model.)
        $validated['middle_column'] = trim($validated['middle_column']) ?: null;

        if ($this->word) {
            $this->word->update($validated);
        } else {
            Word::create($validated);
        }
    }
}
