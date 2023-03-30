<?php

namespace App\Providers;

use App\Models\Admin;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View as FacadesView;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;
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

        Gate::define('approve', function (Admin $admin) {
            return $admin->rank_id >= 6;
        });

        $attrs = ['disabled', 'checked', 'selected'];
        foreach ($attrs as $attr) {
            $this->attr($attr);
        }

        $this->app->instance('number.formatter', $this->getFormatter());
        $this->app->instance('number.formatter_mm', $this->getFormatter('my-MM'));
        Paginator::useBootstrap();
    }

    public function getFormatter($lang = 'en-US') {
        $formatter = new NumberFormatter($lang, NumberFormatter::SPELLOUT);
        $formatter->setTextAttribute(NumberFormatter::DEFAULT_RULESET, '%spellout-ordinal');
        return $formatter;
    }

    public function attr($attr)
    {
        Blade::directive($attr, fn ($x) => "<?= $x ? '$attr' : '' ?>");
    }
}
