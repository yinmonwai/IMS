<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;
use Illuminate\Support\Facades\DB;
class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('status')->insert([
            'name' => 'Apply',
        ]);
        DB::table('status')->insert([
            'name' => 'Assign',
        ]);
        DB::table('status')->insert([
            'name' => 'Inprocess',
        ]);
        DB::table('status')->insert([
            'name' => 'InstructionRequest',
        ]);
        DB::table('status')->insert([
            'name' => 'InstructionReceive',
        ]);
        DB::table('status')->insert([
            'name' => 'TurnDown',
        ]);
        DB::table('status')->insert([
            'name' => 'SendBack',
        ]);
        DB::table('status')->insert([
            'name' => 'Reject',
        ]);
        DB::table('status')->insert([
            'name' => 'Approve',
        ]);
        DB::table('status')->insert([
            'name' => 'ReApply',
        ]);
        
    }
}
