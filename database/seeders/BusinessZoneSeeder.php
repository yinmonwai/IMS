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
            'name' => 'East Dagon Industrial Zone',
            'nameMM' => 'အရှေ့ဒဂုံစက်မှုဇုန်',
            'region_id' => 13,
        ]);
    }
}
