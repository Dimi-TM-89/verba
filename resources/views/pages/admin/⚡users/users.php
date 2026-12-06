<?php

use App\Concerns\WithNotifications;
use App\Livewire\Forms\UserForm;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * Admin: manage users (pupils and teachers).
 * Course: "Admin: Managing Users" (exercise). Minimum requirements of that exercise:
 *  - list with pagination, sort by name, e-mail, admins first, inactive first, filter on name
 *  - update name + e-mail with validation (unique e-mail)
 *  - delete with a confirmation dialog
 *  - the logged-in teacher can NOT edit or delete their own account
 * Extras (from the "advanced" version): create users with a default password, status filter,
 * active switch in the table.
 * Verba delete rule: a pupil with quiz attempts can't be deleted (deactivate instead),
 * the foreign key attempts.user_id uses restrictOnDelete.
 *
 * Created with: php artisan make:livewire pages::admin.users --mfc
 */
new class extends Component
{
    use WithNotifications;
    use WithPagination;

    public UserForm $form;

    #[Url(as: 'q', except: '')]
    public string $filter = '';

    // all | active | inactive | admin
    #[Url(except: 'all')]
    public string $status = 'all';

    #[Url(except: 10)]
    public int $perPage = 10;

    public string $sortColumn = 'name';

    public string $sortDirection = 'asc';

    /*
     * Sorting. "Admins first" = admin descending (1 before 0), "inactive first" = active ascending (0 before 1),
     * so for those two columns the first click sorts the other way around than for text columns.
     */
    public function resort(string $column): void
    {
        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = $column === 'admin' ? 'desc' : 'asc';
        }
    }

    public function updated($propertyName, $propertyValue): void
    {
        if (in_array($propertyName, ['filter', 'status', 'perPage'])) {
            $this->resetPage();
        }
    }

    // Safety net on the server: the buttons are disabled in the view, but a request can be forged
    private function isOwnAccount(User $user): bool
    {
        if ($user->id === auth()->id()) {
            $this->toastError('Je kan je eigen account hier niet aanpassen of verwijderen');

            return true;
        }

        return false;
    }

    public function create(): void
    {
        $this->form->reset();
        $this->resetValidation();
        Flux::modal('userModal')->show();
    }

    public function edit(User $user): void
    {
        if ($this->isOwnAccount($user)) {
            return;
        }
        $this->resetValidation();
        $this->form->set($user);
        Flux::modal('userModal')->show();
    }

    public function saveUser(): void
    {
        $isUpdate = (bool) $this->form->user;
        // a teacher can't take away their own rights via this form
        if ($isUpdate && $this->isOwnAccount($this->form->user)) {
            return;
        }

        $usedDefaultPassword = ! $isUpdate && $this->form->password === '';
        $this->form->save();

        Flux::modal('userModal')->close();
        $message = '<b>'.e($this->form->name).'</b> is '.($isUpdate ? 'aangepast' : 'toegevoegd');
        if ($usedDefaultPassword) {
            $message .= '<br>Wachtwoord: <b>'.UserForm::DEFAULT_PASSWORD.'</b>';
        }
        $this->toastSuccess($message, ['duration' => $usedDefaultPassword ? 6000 : 3000]);
        $this->form->reset();
    }

    // Switch in the table: (de)activate an account. Inactive users are logged out by the ActiveUser middleware.
    public function toggleActive(User $user): void
    {
        if ($this->isOwnAccount($user)) {
            return;
        }
        $user->update(['active' => ! $user->active]);

        $user->active
            ? $this->toastSuccess('<b>'.e($user->name).'</b> is weer actief')
            : $this->toastWarning('<b>'.e($user->name).'</b> is gedeactiveerd en kan niet meer inloggen');
    }

    public function delete(User $user): void
    {
        if ($this->isOwnAccount($user)) {
            return;
        }
        if ($user->attempts()->exists()) {
            $this->toastError('<b>'.e($user->name).'</b> heeft quizresultaten en kan niet verwijderd worden. Deactiveer het account.');

            return;
        }

        $user->delete();
        $this->toastSuccess('<b>'.e($user->name).'</b> is verwijderd');
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->withCount('attempts')
            // filter on name OR e-mail, grouped in a closure so the OR doesn't break the other where clauses
            ->when($this->filter !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$this->filter}%")
                ->orWhere('email', 'like', "%{$this->filter}%")))
            ->when($this->status === 'active', fn ($query) => $query->where('active', true))
            ->when($this->status === 'inactive', fn ($query) => $query->where('active', false))
            ->when($this->status === 'admin', fn ($query) => $query->where('admin', true))
            ->orderBy($this->sortColumn, $this->sortDirection)
            ->orderBy('name')
            ->paginate($this->perPage);
    }
};
