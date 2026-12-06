{{-- One tab panel (course: "Reusable components" > tabs). Visible when the parent's Alpine "active" equals our index.
     x-cloak hides the panel until Alpine has started (no flash of all panels). --}}
@props([
    'index' => 0,
])

<div x-show="active === {{ $index }}" x-cloak>
    {{ $slot }}
</div>
