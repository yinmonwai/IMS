<?php

namespace Database\Seeders;

use App\Models\RawType;
use Illuminate\Database\Seeder;

class RawTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RawType::create([
            'name' => 'Direct Raw',
        ]);

        RawType::create([
            'name' => 'In-Direct Raw',
        ]);

        RawType::create([
            'name' => 'Packaging Raw',
        ]);
    }
}
