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
        \Illuminate\Pagination\Paginator::useTailwind();
        if (\Illuminate\Support\Facades\Schema::hasTable('type_products')) {
            view()->share('loai_sp', \App\Models\TypeProduct::all());
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $shipping_fee = \App\Models\Setting::where('key', 'shipping_fee')->first();
            $free_shipping_threshold = \App\Models\Setting::where('key', 'free_shipping_threshold')->first();
            
            view()->share('shipping_fee_value', $shipping_fee ? (float)$shipping_fee->value : 30000);
            view()->share('free_shipping_threshold_value', $free_shipping_threshold ? (float)$free_shipping_threshold->value : 500000);
        }
    }
}
