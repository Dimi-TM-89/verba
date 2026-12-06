{{--
    OWN reusable component (minimum requirement: ≥ 2 own components with attributes).
    A card for one caput (chapter of the book) with its cover, number, title and word count.
    Clicking the card opens the public word list, already filtered on this caput.

    Usage: <x-caput-card :caput="$caput" />
    Props:
    - caput : a App\Models\Caput model, ideally loaded with ->withCount('words')
    Extra attributes (class, wire:key, ...) are merged onto the outer <a>.

    Used in: home page (overview of all active capita), word list detail modal.
--}}
@props([
    'caput',
])

<a href="{{ route('words', ['caput' => $caput->id]) }}"
    {{ $attributes->merge(['class' => 'group flex items-center gap-4 rounded-lg border border-zinc-200 dark:border-zinc-700 shadow-sm overflow-hidden hover:shadow-md hover:border-accent transition']) }}>
    {{-- cover is an accessor on the Caput model (course: "Eloquent models: part 2" > cover) --}}
    <img src="{{ $caput->cover }}" alt="Caput {{ $caput->number }}" class="size-24 object-cover">
    <div class="flex-1 py-2 pr-4">
        <p class="font-serif text-2xl font-semibold group-hover:text-accent-content">Caput {{ $caput->number }}</p>
        @if($caput->title)
            <p class="text-sm italic text-zinc-500 dark:text-zinc-400">{{ $caput->title }}</p>
        @endif
        @isset($caput->words_count)
            <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $caput->words_count }} woorden</p>
        @endisset
    </div>
</a>
