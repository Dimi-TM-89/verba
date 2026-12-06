<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\DevCommands;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        // Mailpit = local fake mail server (SMTP on port 1025, see MAIL_* in .env).
        // By registering it as a dev command, `php artisan dev` starts it together with
        // the Vite dev server, so every mail Verba sends (contact form, password reset)
        // is caught in Mailpit's inbox instead of going to a real address.
        // Only in the 'local' environment: on a real server (e.g. Combell) a real mail
        // server is used and Mailpit must not run.
        if ($this->app->environment('local')) {
            DevCommands::register('mailpit', 'mailpit')->blue();
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
