<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Vite;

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
        // Ini agar user login bisa diakses dari semua komponen Vue dengan $page.props.auth.user
        Inertia::share([
            'auth' => [
                'user' => fn () => Auth::user(),
            ],
        ]);

        // Jika kamu butuh Vite prefetch
        Vite::prefetch(concurrency: 3);
    }
}
