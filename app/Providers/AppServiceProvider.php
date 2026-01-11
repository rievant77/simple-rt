<?php

namespace App\Providers;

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
        config(['app.locale' => 'id']);
        \Carbon\Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        try {
            // Share settings globally
            $settings = \App\Models\Setting::getGroup('general');

            // Set config for app name if exists
            if (!empty($settings['app_name'])) {
                config(['app.name' => $settings['app_name']]);
            }

            \Illuminate\Support\Facades\View::share('app_settings', $settings);
        } catch (\Exception $e) {
            // Fallback if DB not ready or error
            \Illuminate\Support\Facades\View::share('app_settings', []);
        }
    }
}
