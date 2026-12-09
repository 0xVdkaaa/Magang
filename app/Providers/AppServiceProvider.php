<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\URL;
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
        // Model::unguard() sengaja TIDAK dipakai: global mass-assignment
        // membuat $fillable di model tidak berlaku dan membuka celah
        // mass assignment (mis. field 'role' bisa diubah lewat form).

        // Belt-and-braces with trustProxies above: in production the app is
        // always reached over https (Render), so force https URLs.
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Filament::registerNavigationGroups([
            'Data',
            'Inventory',
            'Access',
        ]);
    }
}
