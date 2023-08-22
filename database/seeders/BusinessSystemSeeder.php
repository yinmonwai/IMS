<?php

namespace Database\Seeders;

use App\Models\BusinessSystem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BusinessSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Schema::disableForeignKeyConstraints();
        // BusinessSystem::whereIn('id',[9,10])->delete();
        // Schema::enableForeignKeyConstraints();
        // placeholder `nameMM` from `name`
        // DB::table('business_systems')->update(['nameMM' => DB::raw('name')]);

        // BusinessSystem::firstOrCreate([
        //     'name' => 'Franchise',
        //     'nameMM' => 'Franchise',
        // ]);
        BusinessSystem::firstOrCreate([
            'name' => 'CMP(Contract, Manufacturing, Process)',
            'nameMM' => 'CMP(Contract, Manufacturing, Process)',
        ]);
    }
}
