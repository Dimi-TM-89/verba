<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

/**
 * Form Object for the admin users page.
 * Course: "Admin: Managing Users" (exercise, "advanced version" as inspiration)
 * + the Form Object pattern of "Admin: Managing Records".
 * Created with: php artisan livewire:form UserForm
 */
class UserForm extends Form
{
    // Default password for a new pupil when the teacher leaves the field empty
    public const DEFAULT_PASSWORD = 'user1234';

    public ?User $user = null;

    public ?int $id = null;

    #[Validate('required|max:255', as: 'naam')]
    public string $name = '';

    // unique rule depends on $id -> see rules()
    #[Validate(as: 'e-mailadres')]
    public string $email = '';

    // Create: empty = default password. Edit: empty = keep the current password.
    #[Validate('nullable|min:8', as: 'wachtwoord')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $active = true;

    #[Validate('boolean')]
    public bool $admin = false;

    /*
     * Course: "Fix the unique validation rule". The e-mail address must be unique over all users,
     * except for the user we are editing (unique:users,email,{id}).
     */
    /** @return array<string, string> */
    public function rules(): array
    {
        return [
            'email' => "required|email|max:255|unique:users,email,{$this->id}",
        ];
    }

    public function set(User $user): void
    {
        $this->user = $user;
        $this->id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';       // never show (or send) the hashed password to the browser
        $this->active = $user->active;
        $this->admin = $user->admin;
    }

    public function save(): void
    {
        $this->name = trim($this->name);
        $this->email = trim($this->email);

        $validated = $this->validate();

        if ($this->user) {
            // Edit: an empty password field means "keep the current password"
            if ($validated['password'] === '') {
                unset($validated['password']);
            }
            // The 'hashed' cast in the User model hashes a new password automatically
            $this->user->update($validated);
        } else {
            $validated['password'] = $validated['password'] ?: self::DEFAULT_PASSWORD;
            $user = User::create($validated);
            // The teacher creates the account, so the e-mail address counts as verified
            // (the dashboard and settings pages use the 'verified' middleware)
            $user->markEmailAsVerified();
        }
    }
}
