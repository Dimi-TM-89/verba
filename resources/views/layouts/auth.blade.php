{{-- Layout for login, register, password reset, ... (course: "Layout component" > guest pages).
     Instead of the starter kit's auth.simple layout we reuse our own Verba layout,
     so guests see the same sidebar. max-w-lg keeps the forms narrow. --}}
<x-layouts::verba :title="$title ?? null">
    <div class="max-w-lg">
        {{ $slot }}
    </div>
</x-layouts::verba>
