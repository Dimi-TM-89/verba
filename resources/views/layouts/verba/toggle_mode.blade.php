{{-- Light/dark mode switch (course: "Layout component" > toggle_mode).
     Alpine.js: x-data makes this button an Alpine component, @click flips $flux.dark.
     The icon that matches the current mode is shown with x-show. --}}
<flux:button id="toggle-mode" x-data @click="$flux.dark = ! $flux.dark" variant="subtle" square class="group"
             aria-label="Wissel tussen licht en donker">
    <flux:icon.sun x-show="$flux.appearance === 'light'" variant="mini"/>
    <flux:icon.moon x-show="$flux.appearance === 'dark'" variant="mini"/>
    <flux:icon.moon x-show="$flux.appearance === 'system' && $flux.dark" variant="mini"/>
    <flux:icon.sun x-show="$flux.appearance === 'system' && ! $flux.dark" variant="mini"/>
</flux:button>
