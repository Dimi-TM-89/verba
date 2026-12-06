<?php

use App\Concerns\WithNotifications;
use App\Models\Caput;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * Admin: manage capita (Vinyl Shop equivalent: Admin > Genres).
 * Course: "Admin: Managing Genres" -> sorting with resort(), inline create + edit,
 * #[Validate] with Dutch labels (as:), validateOnly(), toasts and data-confirm-* delete.
 * Exercises of that chapter included: click the title to edit, pagination with a per-page select.
 *
 * Created with: php artisan make:livewire pages::admin.capita --mfc
 * Route: /admin/capita (name admin.capita), protected by auth + ActiveUser + Admin middleware.
 */
new class extends Component
{
    use WithNotifications;
    use WithPagination;

    // Sorting (course: "Order the table by clicking column headers")
    public string $sortColumn = 'number';

    public string $sortDirection = 'asc';

    // Pagination exercise: number of rows per page, chosen in the table header
    public int $perPage = 10;

    /*
     * Create a new caput: number (required, unique) + an optional title.
     * The rules are Laravel validation rules; as: is the Dutch name used in the error message
     * ("Het veld caputnummer is verplicht."), the messages themselves come from lang/nl (laravel-lang).
     * The inputs are text fields, so the properties are strings; the 'integer' rule checks the content.
     */
    #[Validate('required|integer|min:1|max:99|unique:capita,number', as: 'caputnummer')]
    public string $newNumber = '';

    #[Validate('nullable|max:50', as: 'titel')]
    public string $newTitle = '';

    /*
     * Inline edit of the title (course: "Update a genre").
     * Only the title is editable: the number identifies the caput (cover file caput-{number}.jpg,
     * pupils know "caput 3"). A wrong number = delete (only possible without words) and create again.
     */
    public ?int $editingCaputId = null;

    #[Validate('nullable|max:50', as: 'titel')]
    public string $editingTitle = '';

    // Click on a column header: same column -> flip direction, other column -> sort ascending on it
    public function resort(string $column): void
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }
    }

    // Lifecycle hook: a new per-page value -> back to page 1 (otherwise you might land on an empty page)
    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    // Esc / blur: clear the inputs, leave edit mode and remove the validation errors
    public function resetValues(): void
    {
        $this->reset('newNumber', 'newTitle', 'editingCaputId', 'editingTitle');
        $this->resetValidation();
    }

    // C in CRUD
    public function create(): void
    {
        // validateOnly(): only check these fields, using their #[Validate] rules
        $this->validateOnly('newNumber');
        $this->validateOnly('newTitle');

        $caput = Caput::create([
            'number' => (int) $this->newNumber,
            // an empty input becomes null (no title) instead of an empty string
            'title' => trim($this->newTitle) ?: null,
        ]);

        $this->resetValues();
        $this->toastSuccess("<b>Caput {$caput->number}</b> is toegevoegd");
    }

    // U in CRUD, step 1: route model binding turns the id from wire:click="edit(3)" into a Caput model
    public function edit(Caput $caput): void
    {
        $this->editingCaputId = $caput->id;
        $this->editingTitle = $caput->title ?? '';
    }

    // U in CRUD, step 2: save the new title (Enter in the inline input)
    public function update(Caput $caput): void
    {
        $this->editingTitle = trim($this->editingTitle);

        // Nothing changed: just leave edit mode (no query, no validation error)
        if ($this->editingTitle === ($caput->title ?? '')) {
            $this->resetValues();

            return;
        }

        $this->validateOnly('editingTitle');

        $caput->update([
            'title' => $this->editingTitle ?: null,
        ]);

        $this->resetValues();
        $this->toastSuccess("De titel van <b>Caput {$caput->number}</b> is aangepast");
    }

    /*
     * Extra (Verba): show or hide a caput for pupils. Inactive capita are left out of the
     * public word list and the quizzes (scope Caput::active() / Word::inActiveCaput()).
     */
    public function toggleActive(Caput $caput): void
    {
        $caput->update(['active' => ! $caput->active]);

        $caput->active
            ? $this->toastSuccess("<b>Caput {$caput->number}</b> is nu zichtbaar voor leerlingen")
            : $this->toastWarning("<b>Caput {$caput->number}</b> is nu verborgen voor leerlingen");
    }

    /*
     * D in CRUD. Called by the confirmation modal (data-confirm-action="delete").
     * Agreed delete rule: a caput that still has words can NOT be deleted
     * (the foreign key words.caput_id uses restrictOnDelete, so the database would refuse it too).
     * The button is disabled in the view, this check is the safety net on the server.
     */
    public function delete(Caput $caput): void
    {
        if ($caput->words()->exists()) {
            $this->toastError("<b>Caput {$caput->number}</b> bevat nog woorden en kan niet verwijderd worden");

            return;
        }

        $caput->delete();
        $this->toastSuccess("<b>Caput {$caput->number}</b> is verwijderd");
    }

    /*
     * R in CRUD. #[Computed]: the result is cached during one request and available as $this->capita in the view.
     * withCount('words') adds a words_count column with ONE extra subquery (no N+1 problem).
     */
    #[Computed]
    public function capita()
    {
        return Caput::query()
            ->withCount('words')
            ->orderBy($this->sortColumn, $this->sortDirection)
            ->paginate($this->perPage);
    }
};
