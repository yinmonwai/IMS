<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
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
        DB::table('status')->insert([ //1
            'name' => 'Apply',
        ]);
        DB::table('status')->insert([ //2
            'name' => 'Assign',
        ]);
        DB::table('status')->insert([ //3
            'name' => 'Inprocess',
        ]);
        DB::table('status')->insert([ //4
            'name' => 'InstructionRequest',
        ]);
        DB::table('status')->insert([ //5
            'name' => 'InstructionReceive',
        ]);
        DB::table('status')->insert([ //6
            'name' => 'TurnDown',
        ]);
        DB::table('status')->insert([ //7
            'name' => 'SendBack',
        ]);
        DB::table('status')->insert([ //8
            'name' => 'Reject',
        ]);
        DB::table('status')->insert([ //9
            'name' => 'Approve',
        ]);
        DB::table('status')->insert([ //10
            'name' => 'ReApply',
        ]);
    }
}
