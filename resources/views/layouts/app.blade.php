{{-- Layout for pages of logged-in users (dashboard, settings, ...).
     Course: "Layout component" > authenticated pages: swap the starter kit's
     sidebar layout for our own Verba layout (which already contains <flux:main>). --}}
<x-layouts::verba :title="$title ?? null">
    {{ $slot }}
</x-layouts::verba>
