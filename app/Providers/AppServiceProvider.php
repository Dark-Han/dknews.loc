<?php

namespace App\Providers;

use App\Http\View\Composers\LayoutComposer;
use App\Http\View\Composers\SiteInfoComposer;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;
use Jenssegers\Date\Date;
use Illuminate\Support\Facades\View;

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
        View::composer('newSite.*', LayoutComposer::class);

        Date::setlocale(config('app.locale'));
        View::composer('layout', LayoutComposer::class);
        View::composer('errors.layout', LayoutComposer::class);
        View::composer('siteInfo', SiteInfoComposer::class);
        View::composer('*', function ($view) {
            $view->with('locale',App::getLocale());
        });
    }
}
