<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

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
        $attrs = ['disabled', 'checked'];
        foreach($attrs as $attr) {
            $this->attr($attr);
        }
    }

    public function attr($attr)
    {
        Blade::directive($attr, fn ($x) => "<?= $x ? '$attr' : '' ?>");
    }
}
