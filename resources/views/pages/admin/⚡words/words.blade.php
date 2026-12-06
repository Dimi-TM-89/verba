{{--
    View of Admin > Woorden (course: "Admin: Managing Records").
--}}
<div>
    <x-slot:title>Woorden</x-slot:title>
    <x-slot:description>Beheer de Latijnse woorden en hun betekenis</x-slot:description>

    {{-- Filters: @container + grid, like the records page of the course --}}
    <div class="@container">
        <div class="grid grid-cols-10 gap-4 mb-4">
            <div class="col-span-10 @2xl:col-span-4">
                <flux:input
                    wire:model.live.debounce.500ms="filter"
                    icon="magnifying-glass" placeholder="Zoek in het Latijn of Nederlands" clearable/>
            </div>
            <div class="col-span-5 @2xl:col-span-2">
                <flux:select wire:model.live="caput">
                    <flux:select.option value="%">Alle capita</flux:select.option>
                    @foreach($this->capita as $c)
                        <flux:select.option value="{{ $c->id }}">Caput {{ $c->number }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <div class="col-span-5 @2xl:col-span-2">
                <flux:select wire:model.live="partOfSpeech">
                    <flux:select.option value="%">Alle woordsoorten</flux:select.option>
                    @foreach(\App\Models\Word::PARTS_OF_SPEECH as $value => $label)
                        <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <div class="col-span-10 @2xl:col-span-2">
                <flux:button wire:click="create()" icon="plus" variant="primary" class="w-full">Nieuw woord</flux:button>
            </div>
        </div>
    </div>

    <div class="my-4">{{ $this->words->links() }}</div>

    <x-itf.table cols="w-20, w-auto, w-24, w-44, w-auto, w-28">
        <thead>
        <tr>
            <x-itf.table.header wire:click="resort('caput_id')" :sorted="$sortColumn === 'caput_id'" :direction="$sortDirection">
                Caput
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('latin')" :sorted="$sortColumn === 'latin'" :direction="$sortDirection">
                Latijn
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('gender')" :sorted="$sortColumn === 'gender'" :direction="$sortDirection">
                Geslacht
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('part_of_speech')" :sorted="$sortColumn === 'part_of_speech'" :direction="$sortDirection">
                Woordsoort
            </x-itf.table.header>
            <x-itf.table.header wire:click="resort('dutch')" :sorted="$sortColumn === 'dutch'" :direction="$sortDirection">
                Nederlands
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
        {{-- @forelse: like @foreach, with an @empty part when there are no rows --}}
        @forelse($this->words as $word)
            {{-- Exercise "background color for out of stock records" -> Verba: words of a hidden caput get an amber background --}}
            <tr wire:key="{{ $word->id }}" @class(['bg-amber-50 dark:bg-amber-900/20' => ! $word->caput->active])>
                <td>
                    {{ $word->caput_number }}
                    @unless($word->caput->active)
                        <flux:tooltip content="Dit caput is verborgen voor leerlingen">
                            <flux:icon.eye-slash variant="micro" class="inline text-amber-600"/>
                        </flux:tooltip>
                    @endunless
                </td>
                <td><x-latin-word :word="$word" size="sm"/></td>
                <td><x-gender-badge :gender="$word->gender"/></td>
                <td>{{ $word->part_of_speech_label }}</td>
                <td class="text-zinc-800 dark:text-zinc-100">{{ $word->dutch }}</td>
                <td>
                    <flux:button.group>
                        <flux:button
                            wire:click="edit({{ $word->id }})"
                            tooltip="Aanpassen"
                            icon="pencil-square" size="sm"/>
                        <flux:button
                            data-confirm-title="Woord verwijderen?"
                            data-confirm-message="Wil je <b>{{ $word->latin }}</b> ({{ $word->dutch }}) echt verwijderen? Dit kan niet ongedaan gemaakt worden."
                            data-confirm-param="{{ $word->id }}"
                            data-confirm-text="Verwijderen"
                            @click="$dispatch('confirm', $confirmData())"
                            tooltip="Verwijderen"
                            icon="trash" size="sm"/>
                    </flux:button.group>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    <x-itf.alert variant="error">Geen woorden gevonden</x-itf.alert>
                </td>
            </tr>
        @endforelse
        </tbody>
    </x-itf.table>

    {{-- second set of page links only when the page is long enough --}}
    @if($perPage >= 10)
        <div class="my-4">{{ $this->words->links() }}</div>
    @endif

    {{-- Flyout modal for create AND edit (course: "Add a modal form"). wire:submit runs saveWord() --}}
    <flux:modal name="wordModal" variant="flyout" class="w-full md:w-[28rem]">
        <form wire:submit="saveWord()" class="space-y-5">
            <flux:heading size="lg">{{ $form->id ? 'Woord aanpassen' : 'Nieuw woord' }}</flux:heading>

            <flux:select wire:model="form.caput_id" label="Caput" placeholder="Kies een caput">
                @foreach($this->capita as $c)
                    <flux:select.option value="{{ $c->id }}">Caput {{ $c->number }}{{ $c->title ? ' – '.$c->title : '' }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="form.part_of_speech" label="Woordsoort">
                @foreach(\App\Models\Word::PARTS_OF_SPEECH as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="form.latin" label="Latijn" placeholder="amicus"/>
                <flux:input wire:model="form.middle_column" label="Middenkolom" placeholder="amīcī"/>
            </div>

            <flux:select wire:model="form.gender" label="Geslacht" badge="enkel bij naamwoorden">
                <flux:select.option value="">Geen</flux:select.option>
                @foreach(\App\Models\Word::GENDERS as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="form.dutch" label="Nederlands" placeholder="de vriend"
                        description="Meerdere betekenissen? Scheid ze met een puntkomma ( ; )"/>

            <div class="flex gap-2">
                <flux:spacer/>
                <flux:modal.close>
                    <flux:button variant="ghost">Annuleren</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Opslaan</flux:button>
            </div>
        </form>
    </flux:modal>

    <x-itf.livewire-log/>
</div>
