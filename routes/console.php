<?php

use App\Models\ProfitTransfer;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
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



Artisan::command('t', function () {
    ProfitTransfer::create([
        'transfer_year' => Carbon::now(),
        'transfer_amount' => 1000,
        'currency_id' => 2,
        'transfree_name' => 'Ko Nyi',
        'country_id' => 56,
    ]);
});
