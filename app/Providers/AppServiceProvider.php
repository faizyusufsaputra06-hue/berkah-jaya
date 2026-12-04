<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Profil perusahaan (dikelola dari admin) dibagikan ke halaman publik.
        View::composer(['layouts.app', 'partials.*', 'pages.*'], function ($view) {
            $view->with('profil', CompanyProfile::current());
        });
    }
}
