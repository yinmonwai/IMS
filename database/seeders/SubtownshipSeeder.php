<?php

namespace Database\Seeders;

use App\Models\Subtownship;
use App\Models\Township;
use Illuminate\Database\Seeder;

class SubtownshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $township = Township::firstWhere('TownshipName', 'ပုသိမ်');
        $township && Subtownship::factory()->count(10)->for($township)->create();
    }
}
