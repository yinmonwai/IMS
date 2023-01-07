<?php

namespace Database\Seeders;

use App\Models\SecHsCodeGp;
use Illuminate\Database\Seeder;

class SecHsCodeGpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SecHsCodeGp::create([
            'code' => '01012100003',
            'name' => 'Pure-bred breeding animals',
            'firstCode_id' => 1,
        ]);

        SecHsCodeGp::create([
            'code' => '01012100000',
            'name' => 'Other',
            'firstCode_id' => 1,
        ]);

        SecHsCodeGp::create([
            'code' => '01013010003',
            'name' => 'Pure-bred breeding animals',
            'firstCode_id' => 2,
        ]);

        SecHsCodeGp::create([
            'code' => '01013010003',
            'name' => 'Pure-bred breeding animals',
            'firstCode_id' => 2,
        ]);

        SecHsCodeGp::create([
            'code' => '01022110000',
            'name' => 'Pure-bred breeding animals',
            'firstCode_id' => 3,
        ]);

        SecHsCodeGp::create([
            'code' => '01022110003',
            'name' => 'other',
            'firstCode_id' => 3,
        ]);

        SecHsCodeGp::create([
            'code' => '01023110000',
            'name' => 'Pure-bred breeding animals',
            'firstCode_id' => 4,
        ]);

        SecHsCodeGp::create([
            'code' => '01023110003',
            'name' => 'other',
            'firstCode_id' => 4,
        ]);
    }
}
