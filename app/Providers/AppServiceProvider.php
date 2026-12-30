<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (! app()->runningInConsole()) {
            $host = request()->getHost();
            if (
                app()->environment('production') ||
                request()->header('X-Forwarded-Proto') === 'https' ||
                str_ends_with($host, '.vercel.app') ||
                str_ends_with($host, '.serveousercontent.com') ||
                str_ends_with($host, '.lhr.life') ||
                str_ends_with($host, '.trycloudflare.com')
            ) {
                URL::forceScheme('https');
            }
        }
    }
}