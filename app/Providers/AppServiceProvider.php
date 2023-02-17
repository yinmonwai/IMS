<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use NumberFormatter;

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
        $attrs = ['disabled', 'checked', 'selected'];
        foreach ($attrs as $attr) {
            $this->attr($attr);
        }

        $formatter = new NumberFormatter('en-US', NumberFormatter::SPELLOUT);
        $formatter->setTextAttribute(NumberFormatter::DEFAULT_RULESET, '%spellout-ordinal');

        $this->app->instance('number.formatter', $formatter);
    }

    public function attr($attr)
    {
        Blade::directive($attr, fn ($x) => "<?= $x ? '$attr' : '' ?>");
    }
}
