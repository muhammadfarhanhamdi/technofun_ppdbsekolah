<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\FrontendComposer;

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
        // Apply FrontendComposer to all views except news pages
        View::composer(['welcome', 'about', 'facilities', 'contact', 'dashboard', 'user-dashboard', 'registration', 'Public.*'], FrontendComposer::class);
    }
}
