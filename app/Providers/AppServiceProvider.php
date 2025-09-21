<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;
use App\Http\Responses\LogoutResponse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */

    public $singletons = [
        \Filament\Http\Responses\Auth\Contracts\LoginResponse::class => \App\Http\Responses\LoginResponse::class,
        \Filament\Http\Responses\Auth\Contracts\LogoutResponse::class => \App\Http\Responses\LogoutResponse::class,
    ];



    // public function boot(): void
    // {
    //     $this->routes(function () {
    //         // Default web routes
    //         Route::middleware('web')
    //             ->group(base_path('routes/web.php'));

    //         // Default api routes
    //         Route::middleware('api')
    //             ->prefix('api')
    //             ->group(base_path('routes/api.php'));

    //         // ✅ Load routes/filament.php
    //         Route::middleware('web')
    //             ->group(base_path('routes/filament.php'));
    //     });
    // }


}
