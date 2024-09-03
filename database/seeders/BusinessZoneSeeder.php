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
            'name' => 'Anawyahtar Industrial Zone',
            'nameMM' => 'အနော်ရထာစက်မှုဇုန်',
            'region_id' => 13,
        ]);

        BusinessZone::create([
            'name' => 'Mya Sein Yaung Industrial Zone',
            'nameMM' => 'မြစိမ်းရောင် စက်မှုဇုန်',
            'region_id' => 13,
        ]);
    }
}
