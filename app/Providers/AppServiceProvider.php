<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Plan;
use Illuminate\Support\Facades\View;
use App\Models\SocialLink; // 👈 ده المهم

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {

   
        
        

            $whatsapp = SocialLink::where('is_active', 1)->where('sort',1)->first();

            $view->with('whatsapp', $whatsapp);
        });
    }
}
