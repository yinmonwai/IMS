<?php

namespace Database\Seeders;

use App\Models\BusinessZone;
use Illuminate\Database\Seeder;

class BusinessZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BusinessZone::create([
            'id' => 56,
            'name' => 'Shwe ThanLwin Industrial Zone',
            'nameMM' => 'ရွှေသံလွင် စက်မှုဇုန်',
            'region_id' => 13,
        ]);

        BusinessZone::create([
            'id' => 57,
            'name' => 'Ngwe Pinlal Industrial Zone',
            'nameMM' => 'ငွေပင်လယ် စက်မှုဇုန်',
            'region_id' => 13,
        ]);
    }
}
