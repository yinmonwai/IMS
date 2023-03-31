<?php

namespace Database\Seeders;

use App\Models\BusinessSystem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // placeholder `nameMM` from `name`
        DB::table('business_systems')->update(['nameMM' => DB::raw('name')]);

        BusinessSystem::firstOrCreate([
            'name' => 'Franchise',
            'nameMM' => 'Franchise',
        ]);
    }
}
