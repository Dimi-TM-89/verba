{{--
    View of Admin > Capita (course: "Admin: Managing Genres").
    One root <div>; the title and description go to the named slots of the Verba layout.
--}}
<div>
    <x-slot:title>Capita</x-slot:title>
    <x-slot:description>Beheer de hoofdstukken (capita) van het woordenboek</x-slot:description>

    {{-- Create a new caput: type a number (and optional title) and press Enter.
         Esc clears the fields; no wire:blur here, because then moving from the number
         to the title field would already clear the form. --}}
    <div class="flex flex-wrap items-start gap-4 mb-4">
        <flux:input
            wire:model.live.debounce.500ms="newNumber"
            wire:keydown.enter="create()"
            wire:keydown.esc="resetValues()"
            class="w-56!" type="number" min="1" max="99"
            icon="plus" placeholder="Nieuw caputnummer" label=""/>
        <flux:input
            wire:model="newTitle"
            wire:keydown.enter="create()"
            wire:keydown.esc="resetValues()"
            class="w-80!"
            placeholder="Titel (optioneel)" label="" clearable/>
    </div>

    {{-- x-itf.table + sortable headers (course: "Reusable components" > table) --}}
    <x-itf.table cols="w-24, w-20, w-auto, w-24, w-28, w-28" wire:transition>
        <thead>
        <tr>
            <x-itf.table.header wire:click="resort('number')" :sorted="$sortColumn === 'number'" :direction="$sortDirection">
                Caput
            </x-itf.table.header>
            <th>Cover</th>
            <x-itf.table.header wire:click="resort('title')" :sorted="$sortColumn === 'title'" :direction="$sortDirection">
                Titel
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('words_count')" :sorted="$sortColumn === 'words_count'" :direction="$sortDirection">
                Woorden
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('active')" :sorted="$sortColumn === 'active'" :direction="$sortDirection">
                Zichtbaar
            </x-itf.table.header>
            <th>
                {{-- Pagination exercise: rows per page in the table header --}}
                <flux:select wire:model.live="perPage" size="sm">
                    @foreach ([5, 10, 15, 20] as $value)
                        <flux:select.option value="{{ $value }}">{{ $value }}</flux:select.option>
                    @endforeach
                </flux:select>
            </th>
        </tr>
        </thead>
        <tbody>
        @foreach($this->capita as $caput)
            {{-- wire:key: Livewire needs a unique key per row to update the right row --}}
            <tr wire:key="{{ $caput->id }}">
                <td class="font-serif text-lg font-semibold text-zinc-900 dark:text-white">{{ $caput->number }}</td>
                <td>
                    {{-- cover accessor on the Caput model (falls back to no-cover.png) --}}
                    <img src="{{ $caput->cover }}" alt="Cover caput {{ $caput->number }}" class="size-10 rounded object-cover">
                </td>
                <td>
                    @if($editingCaputId === $caput->id)
                        {{-- Inline edit: x-init focuses the field, Enter saves, Esc/blur cancels --}}
                        <flux:input
                            wire:model="editingTitle"
                            x-init="$el.focus()"
                            wire:keydown.enter="update({{ $caput->id }})"
                            wire:keydown.esc="resetValues()"
                            wire:blur="resetValues()"
                            class="w-full" placeholder="Titel (optioneel)" label=""/>
                    @else
                        {{-- Exercise "make the name clickable": click the title to edit it --}}
                        <span wire:click="edit({{ $caput->id }})" class="cursor-pointer hover:underline">
                            {{ $caput->title ?? '—' }}
                        </span>
                    @endif
                </td>
                <td>{{ $caput->words_count }}</td>
                <td>
                    <flux:switch
                        :checked="$caput->active"
                        wire:click="toggleActive({{ $caput->id }})"
                        aria-label="Caput {{ $caput->number }} zichtbaar voor leerlingen"/>
                </td>
                <td>
                    <div class="flex gap-1">
                        <flux:button
                            wire:click="edit({{ $caput->id }})"
                            tooltip="Titel van caput {{ $caput->number }} aanpassen"
                            icon="pencil-square" size="sm" variant="subtle"/>
                        @if($caput->words_count > 0)
                            {{-- Delete rule: a caput with words can't be deleted, so the button is disabled.
                                 The tooltip sits on a wrapper because a disabled button gets no hover events. --}}
                            <flux:tooltip content="Dit caput bevat nog woorden">
                                <div>
                                    <flux:button icon="trash" size="sm" variant="subtle" disabled/>
                                </div>
                            </flux:tooltip>
                        @else
                            {{-- data-confirm-*: read by $confirmData() (resources/js/notifications.js),
                                 the modal calls delete(id) on this component after "Verwijderen" --}}
                            <flux:button
                                data-confirm-action="delete"
                                data-confirm-param="{{ $caput->id }}"
                                data-confirm-title="Caput {{ $caput->number }} verwijderen?"
                                data-confirm-message="Wil je <b>Caput {{ $caput->number }}</b> echt verwijderen? Dit kan niet ongedaan gemaakt worden."
                                data-confirm-text="Verwijderen"
                                data-confirm-close="Annuleren"
                                @click="$dispatch('confirm', $confirmData())"
                                tooltip="Caput {{ $caput->number }} verwijderen"
                                icon="trash" size="sm" variant="subtle"/>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </x-itf.table>

    <div class="my-4">{{ $this->capita->links() }}</div>

    <x-itf.livewire-log/>
</div>
