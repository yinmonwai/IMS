<?php

namespace Database\Seeders;

use App\Models\IncomeTaxFreePeriod;
use Illuminate\Database\Seeder;

class IncomeTaxFreePeriodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        IncomeTaxFreePeriod::truncate();
        $items = ['id', 'period'];
        $data = [
            [1, '3 years'],
            [2, '5 years'],
            [3, '7 years'],
        ];

        foreach ($data as $v) {
            IncomeTaxFreePeriod::create(array_combine($items, $v));
        }
    }
}
