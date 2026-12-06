<?php

use App\Http\Middleware\ActiveUser;
use App\Http\Middleware\Admin;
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

/*
| Teacher (admin) section. Course: "Middleware".
| Every request passes a pipeline of three checkpoints, in this order:
|   1. 'auth'            -> is someone logged in? (built-in, otherwise redirect to login)
|   2. ActiveUser::class -> is the account active? (own middleware, app/Http/Middleware)
|   3. Admin::class      -> is the user a teacher (admin = true)? (own middleware)
| prefix('admin') puts /admin/ in front of every URI, name('admin.') puts
| 'admin.' in front of every route name (e.g. route('admin.capita')).
*/
Route::middleware(['auth', ActiveUser::class, Admin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/capita');
    Route::livewire('capita', 'pages::admin.capita')->name('capita');
    Route::livewire('woorden', 'pages::admin.words')->name('words');
    Route::livewire('gebruikers', 'pages::admin.users')->name('users');
});

// Starter kit dashboard: only for logged-in, active users with a verified e-mail address
Route::middleware(['auth', 'verified', ActiveUser::class])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Profile, password, appearance, ... pages from the Livewire starter kit
require __DIR__.'/settings.php';
