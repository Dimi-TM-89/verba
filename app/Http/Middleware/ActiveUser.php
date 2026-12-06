<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Course chapter "Middleware" > Create the Active User middleware.
 *
 * A teacher can deactivate a student (active = false) instead of deleting them,
 * because students with quiz attempts may not be deleted (agreed delete rule).
 * A deactivated account is logged out and gets a 403 page.
 * Created with: php artisan make:middleware ActiveUser
 */
class ActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        // Is someone logged in AND is the 'active' column of that user true?
        if (auth()->user() && auth()->user()->active) {
            return $next($request);
        }

        // Not active: end the session first, so the user can't reach any other logged-in page
        auth('web')->logout();

        abort(403, 'Je account is niet actief. Neem contact op met je leerkracht.');
    }
}
