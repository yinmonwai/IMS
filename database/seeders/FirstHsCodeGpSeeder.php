<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FirstHsCodeGp;

class FirstHsCodeGpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FirstHsCodeGp::create([
            'code' => '010121',
            'name' => 'Horses',
            'code_id' => 1,
        ]);

        FirstHsCodeGp::create([
            'code' => '010130',
            'name' => 'Asses',
            'code_id' => 1,
        ]);

        FirstHsCodeGp::create([
            'code' => '010221',
            'name' => 'Cattle',
            'code_id' => 2,
        ]);

        FirstHsCodeGp::create([
            'code' => '010231',
            'name' => 'Buffalo',
            'code_id' => 2,
        ]);
    }
}
