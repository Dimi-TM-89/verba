<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web routes for Verba
|--------------------------------------------------------------------------
| Course: "Basic Routing & Views".
| - Every route gets a name via ->name(): in Blade we always link with
|   route('name') instead of a hard-coded URL, so a URL can change in one
|   place without breaking links.
| - Route::view() returns a static Blade view (no logic needed).
| - The URIs are Dutch (the site is for Dutch-speaking pupils), the route
|   names stay English, just like all other code identifiers.
*/

// Public pages (no login needed)
Route::view('/', 'home')->name('home');
// Route::livewire(): a full-page Livewire component (course: "Shop: master section")
Route::livewire('woorden', 'pages::words')->name('words');
Route::view('contact', 'contact')->name('contact');

// Starter kit dashboard: only for logged-in users with a verified e-mail address
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Profile, password, appearance, ... pages from the Livewire starter kit
require __DIR__.'/settings.php';
