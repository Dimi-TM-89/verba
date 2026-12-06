{{--
    Shared layout of ALL error pages (course: "Custom Error Pages").
    Published with: php artisan vendor:publish --tag=laravel-errors
    Every page in this folder (403, 404, 500, ...) does @extends('errors::minimal'),
    so editing this one file restyles them all.

    Unlike the rest of Verba (component layouts with <x-slot>), the error pages use
    the classic template inheritance: @yield('x') here is filled by @section('x', ...)
    in the child page. The texts ('Not Found', 'Forbidden', ...) are translated to
    Dutch by lang/nl.json (laravel-lang), our own 403 messages are already Dutch
    (see app/Http/Middleware).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Verba</title>
    @include('layouts.verba.favicons')
    {{-- Only the CSS: app.js registers Alpine components, but an error page has no Livewire/Alpine
         (no @fluxScripts), so loading it here would only give an "Alpine is not defined" console error. --}}
    @vite(['resources/css/app.css'])
    @fluxAppearance
</head>
<body class="antialiased bg-white dark:bg-zinc-900">

<div class="flex min-h-screen flex-col items-center justify-center px-4 text-center">

    {{-- Branding: the same logo component as in the sidebar --}}
    <div class="mb-10 flex items-center gap-2 text-sm font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500">
        <x-app-logo-icon class="size-5"/>
        Verba
    </div>

    {{-- Error block: big red status code + message --}}
    <div class="flex items-center gap-6">
        <span class="text-6xl font-black text-red-600 dark:text-red-400">
            @yield('code')
        </span>
        <div class="h-12 w-px bg-zinc-300 dark:bg-zinc-600"></div>
        <span class="text-xl font-medium text-zinc-600 dark:text-zinc-300">
            @yield('message')
        </span>
    </div>

    {{-- Actions: always give the user a way back --}}
    <div class="mt-10 flex gap-3">
        <flux:button variant="ghost" icon="home" href="{{ route('home') }}">Home</flux:button>
        {{-- window.history.back(): plain JavaScript, go to the previous page in the browser history --}}
        <flux:button variant="ghost" icon="arrow-uturn-left" onclick="window.history.back();">Terug</flux:button>
    </div>

</div>

</body>
</html>
