{{--
    Verba layout component (course: "Layout component").
    - Lives in resources/views/layouts, so we use it as <x-layouts::verba> ... </x-layouts::verba>
    - {{ $slot }}  = the default slot: the content of the page that uses this layout
    - $title and $description are *named slots*: a page fills them with
      <x-slot:title>...</x-slot:title> and <x-slot:description>...</x-slot:description>
    - @stack('styles') / @stack('scripts'): a page (or component) can @push extra CSS/JS here
    - The child parts (favicons, navbar, ...) are split into separate files with @include
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Dynamic page title: "Verba" or "Verba: woordenlijst" --}}
    <title>Verba {{ isset($title) ? ': ' . strtolower($title) : '' }}</title>
    <meta name="description" content="{{ $description ?? 'Verba, de woordentrainer voor Latijn' }}">
    @include('layouts.verba.favicons')
    {{-- Vite injects the compiled Tailwind CSS and our JavaScript --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Flux: light/dark mode handling + the Flux CSS --}}
    @fluxAppearance
    @stack('styles')
</head>
<body class="min-h-screen bg-white antialiased dark:bg-zinc-900 dark:text-white">
{{-- Sidebar section --}}
<flux:sidebar sticky collapsible="mobile"
              class="bg-zinc-50/80 dark:bg-zinc-900/80 border-e border-zinc-200 dark:border-zinc-700 backdrop-blur-xs">
    <flux:sidebar.header>
        <x-app-logo :sidebar="true" href="{{ route('home') }}" wire:navigate/>
        <flux:sidebar.collapse class="lg:hidden"/>
    </flux:sidebar.header>
    <flux:separator variant="subtle"/>
    {{-- Navbar at the top of the sidebar --}}
    @include('layouts.verba.navbar')
    <flux:spacer/>
    {{-- Profile section at the bottom of the sidebar --}}
    @include('layouts.verba.profile')
</flux:sidebar>

{{-- Open/close the sidebar on mobile --}}
<flux:header class="lg:hidden">
    <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left"/>
</flux:header>

{{-- Main section --}}
<flux:main class="max-w-400">
    <div class="flex items-center justify-between h-10">
        <flux:heading size="xl" level="1">{{ $title ?? 'Welkom bij Verba' }}</flux:heading>
        @include('layouts.verba.toggle_mode')
    </div>
    <flux:separator variant="subtle" class="mt-2 mb-4"/>
    {{ $slot }}
</flux:main>

{{-- Info section (only visible on your own computer: APP_ENV=local) --}}
@include('layouts.verba.info')

{{-- Toasts + confirmation modal (course: "Notification Components"). Must come BEFORE @fluxScripts! --}}
<x-itf.notifications/>
@fluxScripts
@stack('scripts')
</body>
</html>
