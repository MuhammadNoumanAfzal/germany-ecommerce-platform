<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // Register anonymous component paths
        Blade::anonymousComponentPath(resource_path('views/user/components'), 'user');

        // Explicitly register user components for direct <x-user.components.*> and <x-*> tag usage
        $components = [
            'navbar' => 'user.components.navbar',
            'footer' => 'user.components.footer',
            'product-card' => 'user.components.product-card',
            'product-badge' => 'user.components.product-badge',
            'newsletter' => 'user.components.newsletter',
            'logo' => 'user.components.logo',
        ];

        foreach ($components as $alias => $view) {
            Blade::component($view, $alias);
            Blade::component($view, 'user.components.' . $alias);
        }

        // Share store settings globally with all views
        // Share store settings and active language globally with all views
        view()->composer('*', function ($view) {
            try {
                $storeSettings = \Illuminate\Support\Facades\Cache::remember('store_settings_all', 60, function () {
                    return \App\Models\StoreSetting::all()->pluck('value', 'key');
                });
            } catch (\Throwable $e) {
                $storeSettings = collect();
            }

            // Resolve active language (default to English; check raw $_COOKIE first since JS sets unencrypted cookie)
            $userLang = ($_COOKIE['mehaaj_lang'] ?? null) ?: request()->cookie('mehaaj_lang');
            if (!$userLang) {
                $googtrans = ($_COOKIE['googtrans'] ?? null) ?: request()->cookie('googtrans');
                if ($googtrans && preg_match('#/([^/]+)$#', $googtrans, $m)) {
                    $userLang = strtolower($m[1]);
                }
            }
            if (!in_array($userLang, ['de', 'nl', 'en'])) {
                $userLang = 'en';
            }

            $view->with('storeSettings', $storeSettings);
            $view->with('currentLang', $userLang);
        });
    }
}
