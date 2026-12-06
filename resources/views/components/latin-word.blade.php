{{--
    OWN reusable component (minimum requirement: ≥ 2 own components with attributes).
    Shows a Latin word the way it is printed in the book: the word in a serif font,
    followed by the "middle column" (genitive, 1st person singular, ~a, ~um, ...).

    Usage: <x-latin-word :word="$word" size="lg" />
    Props (course: "Reusable components" > @props):
    - word   : a App\Models\Word model (required)
    - size   : sm | md (default) | lg | xl  -> translated to a Tailwind text size with match()
    - middle : show the middle column? (default true)  e.g. :middle="false"
    Extra attributes (class, ...) are merged onto the outer <span> with $attributes->merge().

    Used in: public word list (cards + detail modal), admin words table.
--}}
@props([
    'word',
    'size' => 'md',
    'middle' => true,
])

@php
    // PHP match expression (course: PHP 8 > structures): one size name -> Tailwind classes
    $latinSize = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-2xl',
        'xl' => 'text-4xl',
        default => 'text-xl',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex flex-wrap items-baseline gap-x-2']) }}>
    {{-- No lang="la" on purpose: EB Garamond then switches to its classical Latin letter forms
         and prints "amicus" as "amicvs", which confuses young learners. --}}
    <span class="font-serif font-semibold {{ $latinSize }} text-zinc-900 dark:text-white">{{ $word->latin }}</span>
    @if($middle && $word->middle_column)
        <span class="font-serif italic text-zinc-500 dark:text-zinc-400">{{ $word->middle_column }}</span>
    @endif
</span>
