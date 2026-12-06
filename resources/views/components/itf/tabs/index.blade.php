{{--
    Tabs container (course: "Reusable components" > tabs, copied from the Vinyl Shop).
    A free replacement for the Flux Pro tabs. Alpine keeps the active tab index in "active".
    Usage: <x-itf.tabs :tabs="['Deze week', 'Altijd']"> <x-itf.tabs.tab :index="0">...</x-itf.tabs.tab> ... </x-itf.tabs>
--}}
@props([
    'tabs'   => [],     // e.g. :tabs="['Overview', 'Details', 'Settings']"
    'active' => 0,      // default active tab index (0-based)
])

<div x-data="{ active: {{ $active }} }" {{ $attributes }}>
    <div class="flex border-b border-zinc-200 dark:border-zinc-700 mb-4">
        @foreach ($tabs as $index => $label)
            <button
                type="button"
                @click="active = {{ $index }}"
                :class="active === {{ $index }}
                    ? 'border-b-2 border-zinc-800 dark:border-white text-zinc-900 dark:text-white font-semibold'
                    : 'text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200'"
                class="px-4 py-2 text-sm -mb-px transition-colors">
                {{ $label }}
            </button>
        @endforeach
    </div>
    {{ $slot }}
</div>
