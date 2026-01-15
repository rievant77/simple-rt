<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Iuran;
use App\Models\Pengeluaran;
use App\Models\Surat;
use App\Models\Bantuan;
use App\Models\User;
use App\Policies\WargaPolicy;
use App\Policies\KartuKeluargaPolicy;
use App\Policies\IuranPolicy;
use App\Policies\PengeluaranPolicy;
use App\Policies\SuratPolicy;
use App\Policies\BantuanPolicy;
use App\Policies\UserPolicy;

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

        // Register Policies
        Gate::policy(Warga::class, WargaPolicy::class);
        Gate::policy(KartuKeluarga::class, KartuKeluargaPolicy::class);
        Gate::policy(Iuran::class, IuranPolicy::class);
        Gate::policy(Pengeluaran::class, PengeluaranPolicy::class);
        Gate::policy(Surat::class, SuratPolicy::class);
        Gate::policy(Bantuan::class, BantuanPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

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
