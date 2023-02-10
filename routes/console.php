<?php

use App\Models\District;
use App\Models\Region;
use App\Models\Subtownship;
use App\Models\Township;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('hello', function () {
    function csv($name, $data)
    {
        $f = fopen($name . '.csv', 'w');
        $data->each(fn ($d) => fputcsv($f, [$d]));
        fclose($f);
    }

    csv('regions', Region::all()->map->RegionNameMM);
    csv('districts', District::all()->map->DistrictNameMM);
    csv('townships', Township::all()->map->TownshipName);
    csv('subtownships', Subtownship::all()->map->subtownship_name_mm);
});
