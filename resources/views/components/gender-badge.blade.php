{{--
    OWN reusable component (minimum requirement: ≥ 2 own components with attributes).
    A small coloured Flux badge for the grammatical gender of a noun.
    The database stores m / f / n (English codes, like all code), the pupil sees the
    Dutch abbreviations from the book: m. (mannelijk), v. (vrouwelijk), o. (onzijdig).

    Usage: <x-gender-badge :gender="$word->gender" />  or  <x-gender-badge gender="f" full />
    Props:
    - gender : 'm', 'f', 'n' or null (null = render nothing, e.g. for verbs)
    - full   : show the full Dutch word instead of the abbreviation (default false)

    Used in: public word list (cards + detail modal), admin words table.
--}}
@props([
    'gender' => null,
    'full' => false,
])

@php
    // [abbreviation, full word, Flux badge colour] per gender; list() destructuring (PHP arrays chapter)
    [$short, $long, $color] = match ($gender) {
        'm' => ['m.', 'mannelijk', 'sky'],
        'f' => ['v.', 'vrouwelijk', 'pink'],
        'n' => ['o.', 'onzijdig', 'amber'],
        default => [null, null, null],
    };
@endphp

@if($short)
    <flux:badge size="sm" :color="$color" :title="$long" {{ $attributes }}>{{ $full ? $long : $short }}</flux:badge>
@endif
