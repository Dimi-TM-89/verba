{{--
    View of the public word list. A Livewire view needs ONE root element (this <div>).
    x-data on the root: a tiny bit of Alpine state that only lives in the browser
    (hide the Dutch meaning to test yourself, no server round trip needed).
--}}
<div x-data="{ hideDutch: false }">
    <x-slot:title>Woordenlijst</x-slot:title>
    <x-slot:description>Alle Latijnse woorden per caput, met hun Nederlandse betekenis</x-slot:description>

    {{-- Filter section (course: "Shop: filter section") --}}
    <div class="grid grid-cols-10 gap-4 mb-4">
        <div class="col-span-10 md:col-span-4 lg:col-span-3">
            {{-- .live.debounce.500ms: wait half a second after the last key press before searching --}}
            <flux:input
                wire:model.live.debounce.500ms="filter"
                icon="magnifying-glass" placeholder="Zoek in het Latijn of Nederlands" label="Zoeken" clearable/>
        </div>
        <div class="col-span-5 md:col-span-2">
            <flux:select wire:model.live="caput" label="Caput">
                <flux:select.option value="%">Alle capita</flux:select.option>
                @foreach($this->capita as $c)
                    <flux:select.option value="{{ $c->id }}">Caput {{ $c->number }} ({{ $c->words_count }})</flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="col-span-5 md:col-span-2">
            <flux:select wire:model.live="partOfSpeech" label="Woordsoort">
                <flux:select.option value="%">Alle woordsoorten</flux:select.option>
                @foreach(\App\Models\Word::PARTS_OF_SPEECH as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="col-span-5 md:col-span-2 lg:col-span-1">
            <flux:select wire:model.live="perPage" label="Per pagina">
                @foreach ([12, 24, 48, 96] as $value)
                    <flux:select.option value="{{ $value }}">{{ $value }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="col-span-5 md:col-span-10 lg:col-span-2 flex items-end pb-2">
            {{-- Alpine only: x-model binds the switch to hideDutch in the browser --}}
            <flux:switch x-model="hideDutch" label="Verberg Nederlands"/>
        </div>
    </div>

    <flux:separator variant="subtle" class="my-4"/>

    {{-- No words found message (course: "Shop: filter section" > handling "no records found") --}}
    @if($this->words->isEmpty())
        <x-itf.alert variant="error" dismissible>
            Geen woorden gevonden
            @if($filter !== '')
                met <b>'{{ $filter }}'</b>
            @endif
            @if($caput !== '%')
                in <b>Caput {{ $this->capita->firstWhere('id', $caput)?->number }}</b>
            @endif
            @if($partOfSpeech !== '%')
                bij de woordsoort <b>{{ \App\Models\Word::PARTS_OF_SPEECH[$partOfSpeech] ?? '' }}</b>
            @endif
        </x-itf.alert>
    @endif

    {{-- Master section: cards with pagination links (course: "Shop: master section").
         @container: the grid reacts to the width of this div, not of the whole screen. --}}
    <div class="@container">
        <div class="my-4">{{ $this->words->links() }}</div>
        <div
            wire:transition
            class="grid grid-cols-1 @2xl:grid-cols-2 @5xl:grid-cols-3 @7xl:grid-cols-4 gap-6">
            @foreach($this->words as $word)
                {{-- wire:key: a unique key per card, so Livewire only updates the cards that changed --}}
                <div
                    wire:key="{{ $word->id }}"
                    x-data="{ peek: false }"
                    class="flex flex-col border border-zinc-200 dark:border-zinc-700 shadow-md rounded-lg overflow-hidden">
                    <div class="flex-1 p-4 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            {{-- own reusable components --}}
                            <x-latin-word :word="$word"/>
                            <x-gender-badge :gender="$word->gender"/>
                        </div>
                        {{-- When "Verberg Nederlands" is on, the meaning is blurred until you tap it --}}
                        <p class="cursor-pointer transition"
                           :class="hideDutch && !peek ? 'blur-sm select-none' : ''"
                           @click="peek = !peek">
                            {{ $word->dutch }}
                        </p>
                    </div>
                    <div class="flex items-center justify-between border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 px-4 py-2">
                        <div class="flex-1 text-sm text-zinc-500 dark:text-zinc-400">
                            Caput {{ $word->caput_number }} · {{ $word->part_of_speech_label }}
                        </div>
                        <div class="flex space-x-2">
                            <flux:button
                                wire:click="addToPracticeSet({{ $word->id }})"
                                tooltip="Toevoegen aan mijn oefenset"
                                icon="plus" variant="subtle" class="cursor-pointer"/>
                            <flux:button
                                wire:click="showWord({{ $word->id }})"
                                tooltip="Details"
                                icon="information-circle" variant="subtle"
                                class="cursor-pointer border border-zinc-200 dark:border-zinc-700"/>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="my-4">{{ $this->words->links() }}</div>
    </div>

    {{-- Detail modal (course: "Shop: detail section").
         $selectedWord is null on the first render, so we use the null-safe operator ?-> --}}
    <flux:modal name="wordModal" class="w-[500px] max-w-full">
        @if($selectedWord)
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-4 border-b border-zinc-300 dark:border-zinc-600 pb-3 pr-8">
                    {{-- pr-8: keep the gender badge clear of the modal close button (top right) --}}
                    <x-latin-word :word="$selectedWord" size="xl"/>
                    <x-gender-badge :gender="$selectedWord->gender" full/>
                </div>
                <flux:text>{{ $selectedWord->part_of_speech_label }}</flux:text>
                <div>
                    <flux:heading>Betekenis</flux:heading>
                    {{-- Several meanings are separated by ";" in the database: explode() makes a list of them --}}
                    <ul class="list-disc list-inside">
                        @foreach(explode(';', $selectedWord->dutch) as $meaning)
                            <li>{{ trim($meaning) }}</li>
                        @endforeach
                    </ul>
                </div>
                <x-caput-card :caput="$selectedWord->caput"/>
                <div class="flex justify-end">
                    <flux:button
                        wire:click="addToPracticeSet({{ $selectedWord->id }})"
                        icon="plus" variant="primary">
                        Toevoegen aan mijn oefenset
                    </flux:button>
                </div>
            </div>
        @endif
    </flux:modal>

    <x-itf.livewire-log/>
</div>
