{{--
    View of Admin > Gebruikers (course: "Admin: Managing Users" exercise).
--}}
<div>
    <x-slot:title>Gebruikers</x-slot:title>
    <x-slot:description>Beheer de leerlingen en leerkrachten</x-slot:description>

    <div class="@container">
        <div class="grid grid-cols-10 gap-4 mb-4">
            <div class="col-span-10 @2xl:col-span-5">
                <flux:input
                    wire:model.live.debounce.500ms="filter"
                    icon="magnifying-glass" placeholder="Zoek op naam of e-mailadres" clearable/>
            </div>
            <div class="col-span-10 @md:col-span-5 @2xl:col-span-3">
                <flux:select wire:model.live="status">
                    <flux:select.option value="all">Alle gebruikers</flux:select.option>
                    <flux:select.option value="active">Enkel actieve</flux:select.option>
                    <flux:select.option value="inactive">Enkel inactieve</flux:select.option>
                    <flux:select.option value="admin">Enkel leerkrachten</flux:select.option>
                </flux:select>
            </div>
            <div class="col-span-10 @md:col-span-5 @2xl:col-span-2">
                <flux:button wire:click="create()" icon="user-plus" variant="primary" class="w-full">Nieuwe gebruiker</flux:button>
            </div>
        </div>
    </div>

    <div class="my-4">{{ $this->users->links() }}</div>

    <x-itf.table cols="w-auto, w-auto, w-28, w-32, w-24, w-28">
        <thead>
        <tr>
            <x-itf.table.header wire:click="resort('name')" :sorted="$sortColumn === 'name'" :direction="$sortDirection">
                Naam
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('email')" :sorted="$sortColumn === 'email'" :direction="$sortDirection">
                E-mail
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('attempts_count')" :sorted="$sortColumn === 'attempts_count'" :direction="$sortDirection">
                Resultaten
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('admin')" :sorted="$sortColumn === 'admin'" :direction="$sortDirection">
                Rol
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('active')" :sorted="$sortColumn === 'active'" :direction="$sortDirection">
                Actief
            </x-itf.table.header>
            <th>
                <flux:select wire:model.live="perPage" size="sm">
                    @foreach ([5, 10, 15, 20, 50] as $value)
                        <flux:select.option value="{{ $value }}">{{ $value }}</flux:select.option>
                    @endforeach
                </flux:select>
            </th>
        </tr>
        </thead>
        <tbody>
        @forelse($this->users as $user)
            {{-- the teacher's own row is protected: no edit, no delete, no (de)activate --}}
            @php($isMe = $user->id === auth()->id())
            <tr wire:key="{{ $user->id }}" @class(['bg-red-50 dark:bg-red-900/20' => ! $user->active])>
                <td class="text-zinc-800 dark:text-zinc-100">
                    {{ $user->name }}
                    @if($isMe)
                        <flux:badge size="sm" color="blue" class="ml-1">jij</flux:badge>
                    @endif
                </td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->attempts_count }}</td>
                <td>
                    @if($user->admin)
                        <flux:badge size="sm" color="blue" icon="academic-cap">Leerkracht</flux:badge>
                    @else
                        <flux:badge size="sm" color="zinc">Leerling</flux:badge>
                    @endif
                </td>
                <td>
                    <flux:switch
                        :checked="$user->active"
                        :disabled="$isMe"
                        wire:click="toggleActive({{ $user->id }})"
                        aria-label="{{ $user->name }} actief"/>
                </td>
                <td>
                    @if($isMe)
                        <flux:tooltip content="Je eigen account beheer je via Instellingen">
                            <div>
                                <flux:button.group>
                                    <flux:button icon="pencil-square" size="sm" disabled/>
                                    <flux:button icon="trash" size="sm" disabled/>
                                </flux:button.group>
                            </div>
                        </flux:tooltip>
                    @else
                        <flux:button.group>
                            <flux:button
                                wire:click="edit({{ $user->id }})"
                                tooltip="Aanpassen"
                                icon="pencil-square" size="sm"/>
                            @if($user->attempts_count > 0)
                                {{-- delete rule: pupils with quiz results are deactivated, not deleted --}}
                                <flux:tooltip content="Heeft quizresultaten: deactiveer in plaats van te verwijderen">
                                    <div>
                                        <flux:button icon="trash" size="sm" disabled/>
                                    </div>
                                </flux:tooltip>
                            @else
                                <flux:button
                                    data-confirm-title="Gebruiker verwijderen?"
                                    data-confirm-message="Wil je <b>{{ $user->name }}</b> echt verwijderen? Dit kan niet ongedaan gemaakt worden."
                                    data-confirm-param="{{ $user->id }}"
                                    data-confirm-text="Verwijderen"
                                    @click="$dispatch('confirm', $confirmData())"
                                    tooltip="Verwijderen"
                                    icon="trash" size="sm"/>
                            @endif
                        </flux:button.group>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    <x-itf.alert variant="error">Geen gebruikers gevonden</x-itf.alert>
                </td>
            </tr>
        @endforelse
        </tbody>
    </x-itf.table>

    @if($perPage >= 10)
        <div class="my-4">{{ $this->users->links() }}</div>
    @endif

    {{-- One modal for create and edit; the texts depend on $form->id --}}
    <flux:modal name="userModal" variant="flyout" class="w-full md:w-[28rem]">
        <form wire:submit="saveUser()" class="space-y-5">
            <flux:heading size="lg">{{ $form->id ? 'Gebruiker aanpassen' : 'Nieuwe gebruiker' }}</flux:heading>

            <flux:input wire:model="form.name" label="Naam" placeholder="Voornaam Achternaam"/>
            <flux:input wire:model="form.email" type="email" label="E-mailadres" placeholder="naam@voorbeeld.be"/>
            {{-- viewable: Flux adds an eye button to show/hide the password --}}
            <flux:input wire:model="form.password" type="password" viewable label="Wachtwoord"
                        description="{{ $form->id ? 'Leeg laten = huidig wachtwoord behouden' : 'Leeg laten = standaardwachtwoord '.\App\Livewire\Forms\UserForm::DEFAULT_PASSWORD }}"/>

            <div class="flex gap-8">
                <flux:switch wire:model="form.active" label="Actief"/>
                <flux:switch wire:model="form.admin" label="Leerkracht"/>
            </div>

            <div class="flex gap-2">
                <flux:spacer/>
                <flux:modal.close>
                    <flux:button variant="ghost">Annuleren</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ $form->id ? 'Opslaan' : 'Gebruiker aanmaken' }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <x-itf.livewire-log/>
</div>
