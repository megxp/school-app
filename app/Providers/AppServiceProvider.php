<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\Middleware\ShareNotifications;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register the notification service as a singleton
        $this->app->singleton('notification', function ($app) {
            return new \App\Services\NotificationService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register the middleware globally
        $this->app['router']->pushMiddlewareToGroup('web', ShareNotifications::class);
        
        // Share common view variables
        View::composer('*', function ($view) {
            $view->with([
                'currentRouteName' => \Illuminate\Support\Facades\Route::currentRouteName(),
                'currentUser' => auth()->user(),
            ]);
        });
    }
}
