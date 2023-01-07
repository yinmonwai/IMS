<?php

namespace Database\Seeders;

use App\Models\HsCode;
use Illuminate\Database\Seeder;

class HsCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        HsCode::create([
            'name' => '0101|Live horses, asses, mules and hinnies.',
        ]);

        HsCode::create([
            'name' => '0102|Electrical energy.',
        ]);

        HsCode::create([
            'name' => '0103|Hydrogen chloride (hydrochloric acid); chlorosulphuric acid..',
        ]);
        HsCode::create([
            'name' => '0104|Oxides of boron; boric acids.',
        ]);
        HsCode::create([
            'name' => '0105|Ammonia, anhydrous or in aqueous solution.',
        ]);
    }
}
