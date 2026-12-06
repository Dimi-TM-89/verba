<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Course chapter "Middleware" > Creating custom middleware for authorization.
 *
 * Authentication ('auth') answers "who are you?", this middleware answers
 * "what are you allowed to do?": only users with admin = true (the teacher)
 * may enter the /admin routes. Created with: php artisan make:middleware Admin
 */
class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Is someone logged in AND is the 'admin' column of that user true?
        if (auth()->user() && auth()->user()->admin) {
            // Yes: pass the request on to the next checkpoint in the pipeline (or the page itself)
            return $next($request);
        }

        // No: stop the request here with a 403 Forbidden error page (see resources/views/errors)
        abort(403, 'Alleen leerkrachten hebben toegang tot deze pagina.');
    }
}
