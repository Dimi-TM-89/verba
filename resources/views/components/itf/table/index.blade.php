{{--
    Table component (course: "Reusable components" > table, copied from the Vinyl Shop).
    Usage: <x-itf.table cols="w-12, w-auto, w-24"> <thead>...</thead> <tbody>...</tbody> </x-itf.table>
    - folder table/ + index.blade.php => tag <x-itf.table>
    - cols: comma separated Tailwind widths, explode() turns it into one <col> per column
    - [&_tr]:... = Tailwind arbitrary variant: styles every <tr> inside this table,
      so we don't have to repeat classes on every row/cell
--}}
@props([
    'border' => false,
    'cols'   => [],     // e.g. cols="w-12, w-auto, w-[200px]"
])

@php
    $border = $border ? 'border border-zinc-800/10 dark:border-white/20' : '';
    if($cols) {
        $cols = explode(',', $cols);
    }
@endphp

<table {{ $attributes->merge(['class' => "
            $border w-full text-left align-top
            text-sm  text-zinc-500 dark:text-zinc-300
            [&_tr]:border-b [&_tr]:border-zinc-800/10 [&_tr]:dark:border-white/20
            [&_tbody_tr:last-child]:border-b-0 [&_tfoot_tr:last-child]:border-b-0
            [&_th]:border-b-3 [&_th]:border-zinc-800/10 [&_th]:dark:border-white/20
            [&_td]:p-2 [&_th]:p-2
            "]) }}>
    @if($cols)
        <colgroup>
            @foreach($cols as $col)
                <col class="{{ trim($col) }}">
            @endforeach
        </colgroup>
    @endif
    {{ $slot }}
</table>
