<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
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
        Paginator::useTailwind();
        view()->composer('*', function ($view) {
            $view->with('authUser', auth()->user());
            //$view->with('posts', \App\Models\Post::all());
            // $view->with('users', \App\Models\User::all());
            //$view->with('jobs', \App\Models\JobOffer::all());
        });
    }
}
